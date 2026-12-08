<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AttendanceScanTest extends TestCase
{
    use RefreshDatabase;
    protected Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.timezone' => 'Asia/Jakarta']);
        Carbon::setTestNow(Carbon::parse('2026-11-21 06:45:00', 'Asia/Jakarta'));
        $class = SchoolClass::create(['name' => '8A', 'grade' => 8]);
        $this->student = Student::create(['nis' => '12345', 'name' => 'Ahmad Siswa', 'class_id' => $class->id, 'qr_token' => str_repeat('a', 48)]);
        Schedule::create(['start_time' => '07:00']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_scanner_page_is_the_main_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Absensi Digital Siswa')->assertSee('AKTIFKAN KAMERA')->assertSee('Scanner alat USB / Bluetooth')->assertSee('Hasil scan diproses otomatis.');
    }

    public function test_unknown_qr_is_rejected_with_requested_message(): void
    {
        $this->postJson('/api/attendance/scan', ['qr_token' => 'unknown'])
            ->assertNotFound()->assertJsonPath('message', 'QR Code tidak dikenali. Silakan hubungi petugas sekolah.');
        $this->assertDatabaseCount('attendance', 0);
    }

    public function test_attendance_scan_is_closed_on_sunday(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-22 06:45:00', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', ['qr_token' => $this->student->qr_token])
            ->assertStatus(403)->assertJsonPath('message', 'Hari Minggu, sekolah libur. Absensi tidak dibuka hari ini.');
        $this->assertDatabaseCount('attendance', 0);
    }

    public function test_valid_student_is_recorded_once_with_server_time(): void
    {
        $this->postJson('/api/attendance/scan', ['qr_token' => $this->student->qr_token])
            ->assertOk()->assertJsonPath('ok', true)->assertJsonPath('attendance.name', 'Ahmad Siswa')
            ->assertJsonPath('attendance.class', '8A')->assertJsonPath('attendance.time', '06:45 WIB')->assertJsonPath('attendance.status', 'HADIR');
        $record = Attendance::firstOrFail();
        $this->assertSame('2026-11-21', $record->attendance_date->toDateString());
        $this->assertSame('06:45:00', $record->entry_time);
        $this->postJson('/api/attendance/scan', ['qr_token' => $this->student->qr_token])
            ->assertStatus(409)->assertJsonPath('message', 'Anda sudah melakukan absensi masuk hari ini.');
        $this->assertSame(1, Attendance::count());
    }

    public function test_checkout_opens_at_noon_and_records_only_the_first_scan(): void
    {
        $scan = ['qr_token' => $this->student->qr_token];
        $this->postJson('/api/attendance/scan', $scan)->assertOk();
        $checkout = $scan + ['mode' => 'exit'];

        Carbon::setTestNow(Carbon::parse('2026-11-21 11:59:59', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', $checkout)->assertForbidden();
        $this->assertNull(Attendance::firstOrFail()->exit_time);

        Carbon::setTestNow(Carbon::parse('2026-11-21 12:00:00', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', $checkout)->assertOk()
            ->assertJsonPath('attendance.time', '12:00 WIB')
            ->assertJsonPath('attendance.status', 'PULANG');

        Carbon::setTestNow(Carbon::parse('2026-11-21 13:00:00', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', $checkout)->assertConflict();
        $this->assertDatabaseCount('attendance', 1);
        $this->assertDatabaseHas('attendance', [
            'student_id' => $this->student->id,
            'entry_time' => '06:45:00',
            'exit_time' => '12:00:00',
            'status' => 'HADIR',
        ]);
    }

    public function test_admin_can_change_checkout_start_used_by_the_scanner(): void
    {
        $this->postJson('/api/attendance/scan', ['qr_token' => $this->student->qr_token])->assertOk();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        $schedule = ['scan_start_time' => '06:00', 'start_time' => '07:00'];
        $this->post(route('admin.schedule.save'), $schedule + ['checkout_start_time' => '06:59'])
            ->assertSessionHasErrors('checkout_start_time');
        $this->post(route('admin.schedule.save'), $schedule + ['checkout_start_time' => '13:30'])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->getJson('/api/attendance/status')->assertOk()->assertJsonPath('checkout_start_time', '13:30');

        $scan = ['qr_token' => $this->student->qr_token, 'mode' => 'exit'];
        Carbon::setTestNow(Carbon::parse('2026-11-21 13:29:59', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', $scan)->assertForbidden()
            ->assertJsonPath('message', 'Absen pulang dibuka mulai pukul 13.30 WIB.');
        Carbon::setTestNow(Carbon::parse('2026-11-21 13:30:00', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', $scan)->assertOk()->assertJsonPath('attendance.status', 'PULANG');
    }

    public function test_checkout_requires_same_day_check_in(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-21 13:00:00', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', [
            'qr_token' => $this->student->qr_token,
            'mode' => 'exit',
        ])->assertConflict();
        $this->assertDatabaseCount('attendance', 0);
    }

    public function test_student_outside_supported_grades_is_rejected(): void
    {
        $class = SchoolClass::create(['name' => '6A', 'grade' => 6]);
        $student = Student::create(['nis' => '777', 'name' => 'Siswa Kelas 7', 'class_id' => $class->id, 'qr_token' => str_repeat('b', 48)]);
        $this->postJson('/api/attendance/scan', ['qr_token' => $student->qr_token])->assertNotFound();
    }

    public function test_grade_seven_student_can_scan_attendance(): void
    {
        $class = SchoolClass::create(['name' => '7F', 'grade' => 7]);
        $student = Student::create(['nis' => '70001', 'name' => 'Siswa Kelas 7', 'class_id' => $class->id, 'qr_token' => str_repeat('c', 48)]);
        $this->postJson('/api/attendance/scan', ['qr_token' => $student->qr_token])
            ->assertOk()->assertJsonPath('attendance.name', 'Siswa Kelas 7')->assertJsonPath('attendance.class', '7F');
    }

    public function test_grade_seven_import_seeds_all_students_with_unique_qr_tokens(): void
    {
        if (!class_exists(\Database\Seeders\GradeSevenStudentsSeeder::class)) {
            $this->markTestSkipped('Seeder siswa lokal tidak tersedia.');
        }

        $this->seed(\Database\Seeders\GradeSevenStudentsSeeder::class);
        $this->assertSame(36, Student::where('class_id', SchoolClass::where('name', '7F')->value('id'))->count());
        $this->assertSame(36, Student::where('class_id', SchoolClass::where('name', '7F')->value('id'))->distinct('qr_token')->count('qr_token'));
    }

    public function test_late_status_uses_configured_school_cutoff(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-21 07:01:00', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', ['qr_token' => $this->student->qr_token])->assertOk()->assertJsonPath('attendance.status', 'TERLAMBAT');
    }

    public function test_admin_login_protects_the_management_page(): void
    {
        $admin = new User(['name' => 'Admin', 'email' => 'admin@test.local', 'password' => Hash::make('strong-password')]);
        $admin->is_admin = true;
        $admin->save();

        $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'strong-password'])
            ->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Ringkasan absensi');
    }

    public function test_admin_can_delete_empty_class(): void
    {
        $admin = new User(['name' => 'Admin', 'email' => 'delete@test.local', 'password' => Hash::make('strong-password')]);
        $admin->is_admin = true;
        $admin->save();
        $class = SchoolClass::create(['name' => '8E', 'grade' => 8]);

        $this->actingAs($admin)->delete(route('admin.classes.delete', $class))->assertRedirect();
        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_admin_cannot_delete_class_with_students(): void
    {
        $admin = new User(['name' => 'Admin', 'email' => 'keep@test.local', 'password' => Hash::make('strong-password')]);
        $admin->is_admin = true;
        $admin->save();

        $this->actingAs($admin)->delete(route('admin.classes.delete', $this->student->schoolClass))
            ->assertRedirect()->assertSessionHas('error');
        $this->assertDatabaseHas('classes', ['id' => $this->student->class_id]);
    }

    public function test_admin_can_search_students_by_nis_name_or_class(): void
    {
        $admin = new User(['name' => 'Admin', 'email' => 'search@test.local', 'password' => Hash::make('strong-password')]);
        $admin->is_admin = true;
        $admin->save();

        $this->actingAs($admin)->get('/admin?student_search=12345')->assertOk()->assertSee('Ahmad Siswa');
        $this->actingAs($admin)->get('/admin?student_search=Ahmad')->assertOk()->assertSee('12345');
        $this->actingAs($admin)->get('/admin?student_search=8A')->assertOk()->assertSee('Ahmad Siswa');
    }

    public function test_admin_report_downloads_as_xlsx(): void
    {
        $admin = new User(['name' => 'Admin', 'email' => 'report@test.local', 'password' => Hash::make('strong-password')]);
        $admin->is_admin = true;
        $admin->save();
        Attendance::create([
            'student_id' => $this->student->id,
            'attendance_date' => '2026-11-21',
            'entry_time' => '06:45:00',
            'status' => 'HADIR',
            'recorded_at' => Carbon::parse('2026-11-21 06:45:00', 'Asia/Jakarta'),
        ]);

        $response = $this->actingAs($admin)->get('/admin/report.xlsx')
            ->assertOk()->assertDownload('laporan-absensi-2026-11-21.xlsx')
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $path = $response->baseResponse->getFile()->getPathname();
        try {
            $this->assertSame('PK', file_get_contents($path, false, null, 0, 2));
            $zip = new \ZipArchive();
            $this->assertTrue($zip->open($path) === true);
            $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
            $strings = $zip->getFromName('xl/sharedStrings.xml');
            $styles = $zip->getFromName('xl/styles.xml');
            $zip->close();
            $this->assertStringContainsString('autoFilter', $sheet);
            $this->assertStringContainsString('Nama Siswa', $sheet);
            $this->assertNotFalse($styles);
        } finally {
            @unlink($path);
        }
    }
}
