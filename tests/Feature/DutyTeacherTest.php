<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DutyTeacherTest extends TestCase
{
    use RefreshDatabase;

    public function test_teachers_have_independent_sessions_and_admin_can_review_logins(): void
    {
        config(['session.driver' => 'database']);
        $cookie = config('session.cookie');
        $password = 'Password-Piket-2026';
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin);
        foreach (['Ayu', 'Budi'] as $name) {
            $this->post(route('admin.duty.store'), [
                'name' => $name,
                'email' => "$name@example.test",
                'password' => $password,
                'password_confirmation' => $password,
            ])->assertRedirect()->assertSessionHasNoErrors();
        }

        $this->switchBrowser();
        $this->get(route('duty.index'))->assertRedirect(route('admin.login'));

        $ayu = $this->post(route('admin.login.submit'), [
            'email' => 'ayu@example.test',
            'password' => $password,
        ])->assertRedirect(route('admin.index'))->getCookie($cookie)->getValue();

        $this->switchBrowser();
        $budi = $this->postJson(route('admin.login.submit'), [
            'email' => 'budi@example.test',
            'password' => $password,
        ])->assertOk()->assertJsonPath('redirect', route('admin.index'))->getCookie($cookie)->getValue();
        $this->assertNotSame($ayu, $budi);

        $this->switchBrowser($ayu);
        $this->get(route('duty.index'))->assertOk()->assertSee('Ayu');
        $this->get(route('admin.index'))->assertOk()->assertSee('Selamat Datang, Ayu!');
        $this->get(route('admin.duty.index'))->assertOk();
        $this->post(route('admin.classes.store'), ['name' => '8B', 'grade' => 8])->assertSessionHas('success');
        $this->post(route('admin.classes.store'), ['name' => '8B', 'grade' => 8])->assertSessionHasErrors('name');
        $this->assertDatabaseCount('classes', 1);
        $this->post(route('admin.logout'))->assertRedirect(route('scanner'));

        $this->switchBrowser($ayu);
        $this->get(route('duty.index'))->assertRedirect(route('admin.login'));

        $this->switchBrowser($budi);
        $this->get(route('duty.index'))->assertOk()->assertSee('Budi');

        $this->switchBrowser();
        $this->actingAs($admin)->get(route('admin.duty.index'))->assertOk()
            ->assertSee('Riwayat Login Guru Piket')->assertSee('ayu@example.test')->assertSee('budi@example.test');
        $this->assertDatabaseCount('duty_teacher_logins', 2);
        $ayuSession = \Illuminate\Support\Facades\DB::table('duty_teacher_logins')
            ->join('users', 'users.id', '=', 'duty_teacher_logins.user_id')
            ->where('users.email', 'ayu@example.test')->value('duty_teacher_logins.id');
        $this->assertDatabaseHas('duty_teacher_activities', [
            'login_id' => $ayuSession, 'teacher_email' => 'ayu@example.test', 'action' => 'Logout',
        ]);
        $this->assertSame(1, \Illuminate\Support\Facades\DB::table('duty_teacher_activities')
            ->where('login_id', $ayuSession)->where('action', 'Menambah kelas')->count());
        $this->get(route('admin.duty.index', ['sesi' => $ayuSession]))->assertOk()
            ->assertSee('Riwayat Aktivitas Guru Piket')->assertSee('Menambah kelas');

        $teacher = User::where('email', 'budi@example.test')->firstOrFail();
        $this->assertTrue(Hash::check($password, $teacher->password));
        $this->patch(route('admin.duty.update', $teacher), ['active' => false])->assertRedirect();
        $this->switchBrowser($budi);
        $this->get(route('duty.index'))->assertForbidden();

        $this->switchBrowser();
        $this->postJson(route('admin.login.submit'), [
            'email' => $teacher->email,
            'password' => $password,
        ])->assertUnprocessable();
        $this->assertDatabaseCount('duty_teacher_logins', 2);
    }

    public function test_staff_can_delete_teacher_accounts_without_erasing_the_audit(): void
    {
        $teacher = User::factory()->create();
        $teacher->forceFill(['is_duty_teacher' => true, 'duty_teacher_active' => true])->save();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->postJson(route('admin.login.submit'), [
            'email' => $teacher->email,
            'password' => 'password',
        ])->assertOk();
        $this->actingAs(User::factory()->create());
        $this->delete(route('admin.duty.destroy', $teacher))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $teacher->id]);
        $this->assertDatabaseHas('duty_teacher_logins', ['user_id' => $teacher->id]);

        $this->actingAs($teacher);
        $this->delete(route('admin.duty.destroy', $admin))->assertNotFound();
        $this->delete(route('admin.duty.destroy', $teacher))->assertRedirect()->assertSessionHas('status');
        $this->assertDatabaseMissing('users', ['id' => $teacher->id]);
        $this->assertDatabaseMissing('duty_teacher_logins', ['user_id' => $teacher->id]);
        $this->assertDatabaseHas('duty_teacher_activities', ['teacher_email' => $teacher->email, 'action' => 'Menghapus akun guru piket']);
    }

    public function test_duty_teacher_can_record_and_correct_absence_for_today(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-03 10:00:00', 'Asia/Jakarta'));
        $teacher = User::factory()->create();
        $teacher->forceFill(['is_duty_teacher' => true, 'duty_teacher_active' => true])->save();
        $class = SchoolClass::create(['name' => '8A', 'grade' => 8]);
        $student = Student::create([
            'nis' => '12345', 'name' => 'Siswa Uji', 'class_id' => $class->id,
            'qr_token' => 'qr-siswa-uji', 'active' => true,
        ]);

        $this->actingAs($teacher)->get(route('duty.index', ['search' => '12345']))
            ->assertOk()->assertSee('Siswa Uji')->assertSee('Belum absen');

        $url = route('duty.attendance.update', $student);
        $today = ['attendance_date' => '2026-12-03'];
        $this->patch($url, $today + ['status' => 'HADIR'])->assertSessionHasErrors('status');
        $this->patch($url, ['attendance_date' => '2026-12-02', 'status' => 'IZIN'])
            ->assertSessionHasErrors('attendance_date');
        $this->assertDatabaseCount('attendance', 0);

        $this->patch($url, $today + ['status' => 'IZIN'])->assertSessionHas('status');
        $this->patch($url, $today + ['status' => 'SAKIT'])->assertSessionHas('status');
        $this->assertDatabaseCount('attendance', 1);
        $this->assertDatabaseHas('attendance', ['student_id' => $student->id, 'status' => 'SAKIT']);

        Attendance::firstOrFail()->update(['status' => 'HADIR']);
        $this->patch($url, $today + ['status' => 'IZIN'])->assertSessionHasErrors('status');
        $this->assertDatabaseHas('attendance', ['student_id' => $student->id, 'status' => 'HADIR']);
        $this->post(route('admin.students.store'), [
            'nis' => '54321', 'name' => 'Siswa Baru', 'gender' => 'Perempuan',
            'class_id' => $class->id, 'active' => true,
        ])->assertSessionHas('qr_created');
        $this->assertDatabaseHas('students', ['nis' => '54321']);
        $this->assertDatabaseHas('duty_teacher_activities', ['teacher_email' => $teacher->email, 'action' => 'Menambah siswa']);
    }

    private function switchBrowser(?string $sessionId = null): void
    {
        Auth::forgetGuards();
        $this->app['session']->driver()->flush();
        $this->defaultCookies = [];
        if ($sessionId !== null) {
            $this->withCookie(config('session.cookie'), $sessionId);
        }
    }
}
