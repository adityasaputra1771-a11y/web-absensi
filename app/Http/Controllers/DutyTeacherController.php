<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolHoliday;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DutyTeacherController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->canAccessDutyPanel(), 403);

        $today = now('Asia/Jakarta');
        $closed = $today->isSunday() || SchoolHoliday::activeOn($today->toDateString())->exists();
        $search = trim($request->string('search')->toString());
        $students = Student::with([
            'schoolClass',
            'attendances' => fn ($query) => $query->whereDate('attendance_date', $today->toDateString()),
        ])->where('active', true)
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%")))
            ->orderBy('name')->orderBy('id')->simplePaginate(25)->withQueryString();

        return view('duty.index', compact('students', 'today', 'closed', 'search'));
    }

    public function setAttendance(Request $request, Student $student)
    {
        abort_unless($request->user()->canAccessDutyPanel(), 403);
        abort_unless($student->active, 404);

        $now = now('Asia/Jakarta');
        $today = $now->toDateString();
        $data = $request->validate([
            'attendance_date' => ['required', 'date_format:Y-m-d', 'in:'.$today],
            'status' => ['required', 'in:IZIN,SAKIT'],
        ], ['attendance_date.in' => 'Tanggal sudah berganti. Muat ulang halaman untuk mencatat absensi hari ini.']);

        if ($now->isSunday() || SchoolHoliday::activeOn($today)->exists()) {
            return back()->withErrors(['status' => 'Sekolah sedang libur. Keterangan absensi tidak dapat dicatat.']);
        }

        $attendance = Attendance::whereDate('attendance_date', $today)->firstOrCreate(
            ['student_id' => $student->id],
            [
                'attendance_date' => $today,
                'entry_time' => $now->format('H:i:s'),
                'recorded_at' => $now,
                'status' => $data['status'],
            ],
        );

        if (!$attendance->wasRecentlyCreated && $attendance->status !== $data['status']) {
            $updated = Attendance::whereKey($attendance->id)->whereIn('status', ['IZIN', 'SAKIT'])
                ->whereNull('exit_time')->update(['status' => $data['status']]);
            if (!$updated) {
                return back()->withErrors(['status' => 'Siswa sudah tercatat hadir. Muat ulang halaman untuk melihat status terbaru.']);
            }
        }

        Log::info('Keterangan absensi dicatat guru piket', [
            'teacher_id' => $request->user()->id,
            'attendance_id' => $attendance->id,
            'status' => $data['status'],
        ]);

        return back()->with('status', 'Keterangan absensi '.$student->name.' berhasil disimpan.');
    }

    public function manage(Request $request)
    {
        abort_unless($request->user()->canManageAttendance(), 403);

        $teachers = User::where('is_duty_teacher', true)->orderBy('name')->get();
        $logins = DB::table('duty_teacher_logins')
            ->join('users', 'users.id', '=', 'duty_teacher_logins.user_id')
            ->select('users.name', 'users.email', 'duty_teacher_logins.id', 'duty_teacher_logins.logged_in_at')
            ->orderByDesc('duty_teacher_logins.id')
            ->simplePaginate(25, ['*'], 'login')->withQueryString();

        $sessionFilter = $request->integer('sesi');
        $activities = DB::table('duty_teacher_activities')
            ->when($sessionFilter > 0, fn ($query) => $query->where('login_id', $sessionFilter))
            ->orderByDesc('id')
            ->simplePaginate(25, ['*'], 'aktivitas')
            ->withQueryString();

        return view('duty.manage', compact('teachers', 'logins', 'activities', 'sessionFilter'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->canManageAttendance(), 403);
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => Str::lower(trim($email))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8', 'max:72', 'confirmed', function ($attribute, $value, $fail) {
                if (strlen($value) > 72) {
                    $fail('Kata sandi maksimal 72 byte.');
                }
            }],
        ]);

        $teacher = new User($data);
        $teacher->is_duty_teacher = true;
        $teacher->duty_teacher_active = true;
        $teacher->save();

        return back()->with('status', 'Akun guru piket berhasil dibuat.');
    }

    public function update(Request $request, User $teacher)
    {
        abort_unless($request->user()->canManageAttendance(), 403);
        abort_unless($teacher->is_duty_teacher && !$teacher->is_admin, 404);
        $data = $request->validate(['active' => ['required', 'boolean']]);

        $teacher->duty_teacher_active = $data['active'];
        $teacher->save();

        return back()->with('status', 'Status akun guru piket diperbarui.');
    }

    public function destroy(Request $request, User $teacher)
    {
        abort_unless($request->user()->canManageAttendance(), 403);
        abort_unless($teacher->is_duty_teacher && !$teacher->is_admin, 404);

        $teacher->delete();

        return back()->with('status', 'Akun guru piket berhasil dihapus.');
    }
}
