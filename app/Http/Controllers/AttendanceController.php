<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\SchoolHoliday;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    public function scan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'qr_token' => ['required', 'string', 'max:128'],
            'mode' => ['sometimes', 'in:entry,exit'],
        ]);
        $now = now('Asia/Jakarta');
        $activeHolidays = SchoolHoliday::activeOn($now->toDateString())->orderBy('category')->get();
        if ($activeHolidays->isNotEmpty()) {
            return response()->json([
                'ok' => false,
                'message' => 'Sekolah sedang libur: '.$activeHolidays->pluck('name')->unique()->implode(', ').'. Absensi tidak dibuka hari ini.',
                'holidays' => $activeHolidays->map(fn ($holiday) => ['name' => $holiday->name, 'category' => $holiday->category, 'description' => $holiday->description]),
            ], 403);
        }
        if ($now->isSunday()) {
            return response()->json(['ok' => false, 'message' => 'Hari Minggu, sekolah libur. Absensi tidak dibuka hari ini.'], 403);
        }
        $student = Student::with('schoolClass')->where('qr_token', $data['qr_token'])->where('active', true)->first();
        if (!$student || !in_array($student->schoolClass->grade, [7, 8, 9], true)) {
            return response()->json(['ok' => false, 'message' => 'QR Code tidak dikenali. Silakan hubungi petugas sekolah.'], 404);
        }
        $dailyAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('attendance_date', $now->toDateString());
        $schedule = Schedule::query()->latest('id')->first();
        $scanTime = $now->format('H:i:s');
        if (($data['mode'] ?? 'entry') === 'exit') {
            $checkoutStart = Schedule::checkoutStart($schedule);
            if ($now->format('H:i') < $checkoutStart) {
                return response()->json(['ok' => false, 'message' => 'Absen pulang dibuka mulai pukul '.str_replace(':', '.', $checkoutStart).' WIB.'], 403);
            }

            $presentAttendance = $dailyAttendance->whereIn('status', ['HADIR', 'TERLAMBAT']);
            if (!$presentAttendance->exists()) {
                return response()->json(['ok' => false, 'message' => 'Silakan lakukan absen masuk hari ini terlebih dahulu.'], 409);
            }
            if (!$presentAttendance->whereNull('exit_time')->update(['exit_time' => $scanTime])) {
                return response()->json(['ok' => false, 'message' => 'Absen pulang sudah tercatat atau data kehadiran telah berubah.'], 409);
            }

            return $this->scanSuccess($student, $now, 'PULANG', 'Absen pulang berhasil!');
        }

        if ($dailyAttendance->exists()) {
            return response()->json(['ok' => false, 'message' => 'Anda sudah melakukan absensi masuk hari ini.'], 409);
        }
        $scanStart = $schedule?->scan_start_time ?? '06:00:00';
        $cutoff = $schedule?->start_time ?? '07:00:00';
        if ($scanTime < $scanStart) {
            return response()->json(['ok' => false, 'message' => 'Absensi belum dibuka. Pemindaian dimulai pukul '.substr($scanStart, 0, 5).' WIB.'], 403);
        }
        try {
            $attendance = Attendance::create([
                'student_id' => $student->id, 'attendance_date' => $now->toDateString(),
                'entry_time' => $scanTime, 'status' => $scanTime > $cutoff ? 'TERLAMBAT' : 'HADIR', 'recorded_at' => $now,
            ]);
        } catch (QueryException $exception) {
            if (str_contains(strtolower($exception->getMessage()), 'unique') || str_contains(strtolower($exception->getMessage()), 'duplicate')) {
                return response()->json(['ok' => false, 'message' => 'Anda sudah melakukan absensi masuk hari ini.'], 409);
            }
            throw $exception;
        }
        return $this->scanSuccess($student, $now, $attendance->status, 'Absensi berhasil!');
    }

    private function scanSuccess(Student $student, Carbon $now, string $status, string $message): JsonResponse
    {
        return response()->json(['ok' => true, 'message' => $message, 'attendance' => [
            'name' => $student->name, 'nis' => $student->nis, 'class' => $student->schoolClass->name,
            'photo' => $student->photoUrl(),
            'date' => $now->locale('id')->translatedFormat('l, d F Y'), 'time' => $now->format('H:i').' WIB', 'status' => $status,
        ]]);
    }

    public function todayStatus(): JsonResponse
    {
        $today = now('Asia/Jakarta')->toDateString();
        $checkoutStart = Schedule::checkoutStart(Schedule::query()->latest('id')->first());
        $holidays = SchoolHoliday::activeOn($today)->orderBy('category')->get();
        if ($holidays->isNotEmpty()) {
            return response()->json([
                'closed' => true,
                'checkout_start_time' => $checkoutStart,
                'message' => 'Sekolah sedang libur hari ini.',
                'holidays' => $holidays->map(fn ($holiday) => ['name' => $holiday->name, 'category' => $holiday->category, 'description' => $holiday->description]),
            ]);
        }
        $isSunday = now('Asia/Jakarta')->isSunday();
        return response()->json([
            'closed' => $isSunday,
            'checkout_start_time' => $checkoutStart,
            'message' => $isSunday ? 'Hari Minggu, sekolah libur. Absensi masuk tidak dibuka hari ini.' : null,
            'holidays' => [],
        ]);
    }

    public function recent(): JsonResponse
    {
        return response()->json(Attendance::with(['student:id,name,class_id', 'student.schoolClass:id,name'])
            ->withoutSchoolHolidays()->whereDate('attendance_date', now('Asia/Jakarta')->toDateString())->latest('recorded_at')->limit(8)->get()
            ->map(fn ($row) => ['name' => $row->student->name, 'class' => $row->student->schoolClass->name, 'time' => Carbon::parse($row->entry_time)->format('H:i'), 'status' => $row->status]));
    }
}
