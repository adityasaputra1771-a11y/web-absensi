<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Tests\TestCase;

class StudentImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_import_a_class_and_get_distinct_scannable_qr_tokens(): void
    {
        $staff = User::factory()->create();
        $staff->forceFill(['is_duty_teacher' => true, 'duty_teacher_active' => true])->save();
        $this->actingAs($staff);
        $class = SchoolClass::create(['name' => '7A', 'grade' => 7]);

        $template = $this->get(route('admin.students.import.template'))->assertDownload('template-impor-siswa.xlsx');
        $this->assertStringStartsWith('PK', $template->streamedContent());
        $this->upload($class, [['00123', 'Ayu Siswa', 'P'], [56789, 'Budi Siswa', 'L']])
            ->assertRedirect(route('admin.index'))->assertSessionHas('imported_qr_class', '7A');

        $students = Student::where('class_id', $class->id)->get();
        $this->assertCount(2, $students);
        $this->assertSame(2, $students->pluck('qr_token')->unique()->count());
        $ayu = $students->firstWhere('nis', '00123');
        $this->assertSame('Perempuan', $ayu->gender);
        $this->get(route('admin.index'))->assertOk()->assertSee('QR kelas siap diekspor.');

        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-03 06:30:00', 'Asia/Jakarta'));
        $this->postJson('/api/attendance/scan', ['qr_token' => $ayu->qr_token])->assertOk()
            ->assertJsonPath('attendance.name', 'Ayu Siswa');

        $this->upload($class, [['99999', 'Siswa Baru', 'P'], ['00123', 'Duplikat', 'L']])
            ->assertSessionHasErrors('file', null, 'studentImport');
        $this->assertDatabaseCount('students', 2);
        $this->assertDatabaseMissing('students', ['nis' => '99999']);
    }

    public function test_existing_workbook_can_have_a_title_and_reordered_columns(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        $class = SchoolClass::create(['name' => '7B', 'grade' => 7]);

        $this->upload($class, [[1, 'Citra', '00045', 'Catatan']], [
            ['Daftar Siswa 7B'],
            ['No.', 'Nama Lengkap', 'Nomor Induk Siswa', 'Catatan'],
        ])->assertRedirect(route('admin.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('students', [
            'class_id' => $class->id, 'nis' => '00045', 'name' => 'Citra', 'gender' => null,
        ]);
    }

    private function upload(SchoolClass $class, array $rows, array $heading = [['NIS', 'Nama', 'Jenis Kelamin']])
    {
        $path = tempnam(sys_get_temp_dir(), 'student-import-');
        try {
            $writer = new Writer();
            $writer->openToFile($path);
            foreach (array_merge($heading, $rows) as $row) {
                $writer->addRow(Row::fromValues($row));
            }
            $writer->close();

            return $this->post(route('admin.students.import'), [
                'class_id' => $class->id,
                'file' => new UploadedFile($path, 'kelas.xlsx', null, null, true),
            ]);
        } finally {
            unlink($path);
        }
    }
}
