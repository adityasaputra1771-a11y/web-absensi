<?php

namespace App\Http\Middleware;

use App\Support\DutyTeacherActivity;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordDutyTeacherActivity
{
    private const ACTIONS = [
        'admin.index' => 'Membuka dashboard',
        'admin.logout' => 'Logout',
        'admin.duty.index' => 'Membuka pengelolaan guru piket',
        'admin.duty.store' => 'Membuat akun guru piket',
        'admin.duty.update' => 'Mengubah status akun guru piket',
        'admin.duty.destroy' => 'Menghapus akun guru piket',
        'admin.students.store' => 'Menambah siswa',
        'admin.students.import' => 'Mengimpor siswa dari Excel',
        'admin.students.qr' => 'Membuka QR siswa',
        'admin.students.update' => 'Mengubah data siswa',
        'admin.students.delete' => 'Menonaktifkan siswa',
        'admin.qr.export' => 'Meminta ekspor QR siswa',
        'admin.classes.store' => 'Menambah kelas',
        'admin.classes.update' => 'Mengubah kelas',
        'admin.classes.delete' => 'Menghapus kelas',
        'admin.attendance.store' => 'Mencatat absensi',
        'admin.attendance.edit' => 'Mengoreksi status absensi',
        'admin.schedule.save' => 'Mengubah jadwal absensi',
        'admin.holidays.store' => 'Menambah hari libur',
        'admin.holidays.update' => 'Mengubah hari libur',
        'admin.holidays.destroy' => 'Menghapus hari libur',
        'admin.report' => 'Mengunduh laporan Excel',
        'admin.report.pdf' => 'Mengunduh laporan PDF',
        'admin.report.print' => 'Membuka laporan cetak',
        'duty.index' => 'Membuka absensi harian',
        'duty.attendance.update' => 'Mencatat izin atau sakit',
        'attendance.scan' => 'Memindai QR absensi',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $teacher = $request->user();
        $route = $request->route();
        $action = self::ACTIONS[$route->getName()] ?? null;

        if (!$teacher?->canAccessDutyPanel() || $teacher->is_admin || !$action) {
            return $next($request);
        }

        $loginId = $request->session()->get('duty_teacher_login_id');
        if (!$loginId) {
            $loginId = DutyTeacherActivity::start($request, $teacher, 'Melanjutkan sesi');
        }

        $response = $next($request);
        $flash = $request->session()->get('_flash.new', []);
        $successful = $response->isSuccessful() || ($response->isRedirection()
            && ($route->named('admin.logout') || array_intersect($flash, ['success', 'status', 'qr_created']))
            && !in_array('errors', $flash, true));

        if ($successful) {
            $details = [];
            foreach ($route->parameters() as $target) {
                if ($target instanceof Model) {
                    $details[] = 'ID '.$target->getKey();
                }
            }

            $status = $request->input('status');
            if (in_array($status, ['HADIR', 'TERLAMBAT', 'IZIN', 'SAKIT'], true)) {
                $details[] = $status;
            }
            if ($route->named('attendance.scan')) {
                $details[] = $request->input('mode') === 'exit' ? 'Pulang' : 'Masuk';
            }
            if ($route->named('admin.qr.export')) {
                $details[] = strtoupper($request->input('format')).' · '.$request->integer('count').' QR';
            }

            DutyTeacherActivity::record($teacher, $loginId, $action, $details ? implode(' · ', $details) : null);
        }

        return $response;
    }
}
