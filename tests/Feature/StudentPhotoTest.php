<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class StudentPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_photo_persists_in_database_and_requires_a_signed_url(): void
    {
        config(['filesystems.student_photos_in_database' => true]);
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $class = SchoolClass::create(['name' => '7A', 'grade' => 7]);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jfXkAAAAASUVORK5CYII=');

        $this->actingAs($admin)->post(route('admin.students.store'), [
            'nis' => '01234',
            'name' => 'Siswa Tes',
            'gender' => 'Perempuan',
            'class_id' => $class->id,
            'active' => true,
            'photo' => UploadedFile::fake()->createWithContent('foto.png', $png),
        ])->assertRedirect()->assertSessionHas('qr_created');

        $student = Student::where('nis', '01234')->firstOrFail();
        $this->assertDatabaseHas('student_photos', ['student_id' => $student->id, 'mime_type' => 'image/png']);
        $signedUrl = $student->photoUrl();
        $response = $this->get($signedUrl)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame($png, $response->getContent());
        $this->get(strtok($signedUrl, '?'))->assertForbidden();
        $this->travel(6)->minutes();
        $this->get($signedUrl)->assertForbidden();
    }
}
