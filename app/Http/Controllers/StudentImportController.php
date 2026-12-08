<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\XLSX\Options;
use OpenSpout\Reader\XLSX\Reader;
use OpenSpout\Writer\XLSX\Writer;
use Throwable;

class StudentImportController extends Controller
{
    private const HEADERS = ['NIS', 'Nama', 'Jenis Kelamin'];
    private const LIMIT = 100;

    public function template(Request $request)
    {
        abort_unless($request->user()->canManageAttendance(), 403);

        return response()->streamDownload(function () {
            $writer = new Writer();
            $writer->openToFile('php://output');
            $writer->addRow(Row::fromValues(self::HEADERS));
            $writer->close();
        }, 'template-impor-siswa.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->canManageAttendance(), 403);
        $data = $request->validateWithBag('studentImport', [
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'file' => ['required', 'file', 'mimes:xlsx', 'extensions:xlsx', 'max:2048'],
        ], [
            'class_id.required' => 'Pilih kelas tujuan.',
            'class_id.exists' => 'Kelas tujuan tidak ditemukan.',
            'file.required' => 'Pilih file Excel untuk diimpor.',
            'file.mimes' => 'Gunakan file Excel berformat .xlsx.',
            'file.extensions' => 'Nama file harus berakhiran .xlsx.',
            'file.max' => 'Ukuran file Excel maksimal 2 MB.',
        ]);

        $class = SchoolClass::findOrFail($data['class_id']);
        $students = $this->readStudents($data['file']->getPathname());
        $existingNis = Student::whereIn('nis', array_column($students, 'nis'))->pluck('nis');
        if ($existingNis->isNotEmpty()) {
            $this->invalidFile('NIS berikut sudah terdaftar: '.$existingNis->take(10)->implode(', ').'. Hapus baris tersebut dari file sebelum mengimpor ulang.');
        }

        try {
            DB::transaction(function () use ($class, $students) {
                foreach ($students as $student) {
                    Student::create($student + [
                        'class_id' => $class->id,
                        'qr_token' => Str::random(32),
                        'active' => true,
                    ]);
                }
            });
        } catch (UniqueConstraintViolationException) {
            $this->invalidFile('Ada NIS yang baru saja terdaftar. Periksa daftar siswa sebelum mengimpor ulang.');
        }

        return redirect()->route('admin.index')
            ->with('imported_qr_class', $class->name)
            ->with('success', count($students).' siswa berhasil diimpor ke kelas '.$class->name.'. QR kelas siap diekspor.');
    }

    private function readStudents(string $path): array
    {
        $options = new Options();
        $options->SHOULD_PRESERVE_EMPTY_ROWS = true;
        $reader = new Reader($options);
        $students = [];
        $seenNis = [];
        $columns = null;

        try {
            $reader->open($path);
            try {
                foreach ($reader->getSheetIterator() as $sheet) {
                    foreach ($sheet->getRowIterator() as $line => $row) {
                        $raw = $row->toArray();
                        $cells = array_map(
                            fn ($value) => is_string($value) || is_int($value) ? trim((string) $value) : '',
                            $raw,
                        );
                        if ($columns === null) {
                            $columns = $this->findColumns($cells);
                            if ($columns === null && $line >= 30) {
                                break;
                            }
                            continue;
                        }
                        if ($line > 1000) {
                            $this->invalidFile('Data harus berada dalam 1.000 baris pertama. Hapus baris kosong yang berlebihan.');
                        }
                        $nis = $cells[$columns['nis']] ?? '';
                        $name = $cells[$columns['name']] ?? '';
                        $genderValue = $cells[$columns['gender'] ?? -1] ?? '';
                        $studentCells = array_intersect_key($raw, array_flip($columns));
                        if (!array_filter($studentCells, fn ($value) => is_string($value) ? trim($value) !== '' : $value !== null)) {
                            continue;
                        }
                        if (count($students) >= self::LIMIT) {
                            $this->invalidFile('Impor dibatasi hingga '.self::LIMIT.' siswa per file.');
                        }
                        $gender = match (Str::lower($genderValue)) {
                            'l', 'laki-laki', 'laki laki', 'laki' => 'Laki-laki',
                            'p', 'perempuan' => 'Perempuan',
                            default => null,
                        };

                        if ($nis === '' || mb_strlen($nis) > 40 || $name === '' || mb_strlen($name) > 120) {
                            $this->invalidFile("Baris {$line}: periksa NIS dan nama siswa.");
                        }
                        if ($genderValue !== '' && $gender === null) {
                            $this->invalidFile("Baris {$line}: gunakan L atau P untuk jenis kelamin.");
                        }
                        $key = Str::lower($nis);
                        if (isset($seenNis[$key])) {
                            $this->invalidFile("Baris {$line}: NIS {$nis} muncul lebih dari sekali di file.");
                        }
                        $seenNis[$key] = true;
                        $students[] = ['nis' => $nis, 'name' => $name, 'gender' => $gender];
                    }
                    break;
                }
            } finally {
                $reader->close();
            }
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            $this->invalidFile('File Excel tidak dapat dibaca. Simpan ulang sebagai .xlsx atau gunakan template.');
        }

        if ($columns === null) {
            $this->invalidFile('Kolom NIS dan nama siswa tidak ditemukan pada 30 baris pertama di lembar pertama.');
        }
        if (!$students) {
            $this->invalidFile('Belum ada data siswa pada lembar pertama.');
        }

        return $students;
    }

    private function findColumns(array $cells): ?array
    {
        $columns = [];
        foreach ($cells as $index => $label) {
            $label = preg_replace('/[^a-z0-9]/', '', Str::lower($label));
            $field = match ($label) {
                'nis', 'nomorinduksiswa', 'noinduk', 'noinduksiswa', 'nomorinduk' => 'nis',
                'nama', 'namasiswa', 'namalengkap', 'namapesertadidik', 'namalengkapsiswa' => 'name',
                'jk', 'jeniskelamin', 'lp' => 'gender',
                default => null,
            };
            if ($field !== null) {
                $columns[$field] ??= $index;
            }
        }

        return isset($columns['nis'], $columns['name']) ? $columns : null;
    }

    private function invalidFile(string $message): never
    {
        throw ValidationException::withMessages(['file' => $message])->errorBag('studentImport');
    }
}
