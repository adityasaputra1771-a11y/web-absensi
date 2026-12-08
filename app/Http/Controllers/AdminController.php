<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\SchoolHoliday;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Support\DutyTeacherActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function loginForm() { return view('admin.login'); }
    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required','email'], 'password' => ['required','string']]);
        $credentials['email'] = Str::lower(trim($credentials['email']));
        // Long-running local servers can retain older process environment values after .env changes.
        $configuredEnvironment = \Dotenv\Dotenv::createArrayBacked(base_path())->safeLoad();
        $adminEmail = Str::lower(trim((string) ($configuredEnvironment['ADMIN_EMAIL'] ?? env('ADMIN_EMAIL', ''))));
        $adminPassword = (string) ($configuredEnvironment['ADMIN_PASSWORD'] ?? env('ADMIN_PASSWORD', ''));

        // Reconcile the configured admin on the active database if its user row is missing or stale.
        if ($adminEmail !== ''
            && $adminPassword !== ''
            && hash_equals($adminEmail, $credentials['email'])
            && hash_equals($adminPassword, $credentials['password'])) {
            $admin = User::firstOrNew(['email' => $adminEmail]);
            $admin->name = 'Admin SMPN 3 Kragilan';
            $admin->password = Hash::make($adminPassword);
            $admin->is_admin = true;
            $admin->save();

            Auth::login($admin);
            $request->session()->regenerate();

            if ($request->expectsJson()) {
                return response()->json(['ok' => true, 'message' => 'Login berhasil.', 'redirect' => route('admin.index')]);
            }

            return redirect()->route('admin.index');
        }

        if (Auth::attemptWhen($credentials, fn (User $user) => $user->canManageAttendance())) {
            $request->session()->regenerate();
            $user = Auth::user();
            if (!$user->is_admin) {
                DutyTeacherActivity::start($request, $user);
            }

            if ($request->expectsJson()) {
                return response()->json(['ok' => true, 'message' => 'Login berhasil.', 'redirect' => route('admin.index')]);
            }
            return redirect()->route('admin.index');
        }

        $message = 'Email atau kata sandi tidak sesuai, atau akun tidak aktif.';
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->withErrors(['email' => $message])->onlyInput('email');
    }
    private function guardStaff(): void { abort_unless(Auth::user()?->canManageAttendance(), 403); }
    public function logout(Request $request) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('scanner'); }
    public function index(Request $request)
    {
        $this->guardStaff();
        $studentSearch = trim((string) request('student_search', ''));
        $studentQuery = Student::with('schoolClass')->orderBy('name');
        $studentClassId = $request->integer('student_class_id') ?: null;
        if ($studentClassId && !SchoolClass::whereKey($studentClassId)->exists()) {
            $studentClassId = null;
        }
        $studentQuery->when($studentClassId, fn ($query) => $query->where('class_id', $studentClassId));
        if ($studentSearch !== '') {
            $studentQuery->where(function ($query) use ($studentSearch) {
                $query->where('nis', 'like', "%{$studentSearch}%")
                    ->orWhere('name', 'like', "%{$studentSearch}%")
                    ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('name', 'like', "%{$studentSearch}%"));
            });
        }
        $attendanceSearch = trim((string) request('attendance_search', ''));
        $attendanceAll = request()->boolean('attendance_all');
        $today = now('Asia/Jakarta')->toDateString();
        $attendanceQuery = Attendance::with('student.schoolClass')->withoutSchoolHolidays()->whereDate('attendance_date', $today);
        if ($attendanceSearch !== '') {
            $attendanceQuery->whereHas('student', fn ($query) => $query
                ->where('name', 'like', "%{$attendanceSearch}%")
                ->orWhere('nis', 'like', "%{$attendanceSearch}%"));
        } elseif (!$attendanceAll) {
            $attendanceQuery->limit(5);
        }
        $now = now('Asia/Jakarta');
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $monthRecords = Attendance::withoutSchoolHolidays()->whereBetween('attendance_date', [$monthStart->toDateString(), $monthEnd->toDateString()]);
        $monthlyPresentCount = (clone $monthRecords)->where('status', 'HADIR')->count();
        $monthlyLateCount = (clone $monthRecords)->where('status', 'TERLAMBAT')->count();
        $monthlyTotal = $monthlyPresentCount + $monthlyLateCount;

        $chartPeriod = in_array($request->query('chart_period'), ['7days', '30days', 'month'], true) ? $request->query('chart_period') : '7days';
        $chartStart = match ($chartPeriod) {
            '30days' => $now->copy()->subDays(29)->startOfDay(),
            'month' => $monthStart->copy()->startOfDay(),
            default => $now->copy()->subDays(6)->startOfDay(),
        };
        $chartEnd = $now->copy()->startOfDay();
        $dailyGrouped = Attendance::query()->withoutSchoolHolidays()
            ->select('attendance_date', 'status', DB::raw('COUNT(*) as total'))
            ->whereBetween('attendance_date', [$chartStart->toDateString(), $chartEnd->toDateString()])
            ->whereIn('status', ['HADIR', 'TERLAMBAT'])
            ->groupBy('attendance_date', 'status')->get();
        $dailyCounts = [];
        foreach ($dailyGrouped as $record) {
            $dateKey = $record->attendance_date instanceof Carbon ? $record->attendance_date->toDateString() : substr((string) $record->attendance_date, 0, 10);
            $dailyCounts[$dateKey][$record->status] = (int) $record->total;
        }
        $chartLabels = $chartPresent = $chartLate = [];
        for ($day = $chartStart->copy(); $day->lte($chartEnd); $day->addDay()) {
            $dateKey = $day->toDateString();
            $chartLabels[] = $day->locale('id')->translatedFormat('d M');
            $chartPresent[] = $dailyCounts[$dateKey]['HADIR'] ?? 0;
            $chartLate[] = $dailyCounts[$dateKey]['TERLAMBAT'] ?? 0;
        }

        $calendarMonthValue = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('calendar_month', ''))
            ? $request->query('calendar_month') : $now->format('Y-m');
        $calendarStart = Carbon::createFromFormat('!Y-m', $calendarMonthValue, 'Asia/Jakarta')->startOfMonth();
        $calendarEnd = $calendarStart->copy()->endOfMonth();
        $calendarVisibleStart = $calendarStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarVisibleEnd = $calendarEnd->copy()->endOfWeek(Carbon::SUNDAY);
        $calendarHolidays = SchoolHoliday::where('is_active', true)
            ->whereDate('start_date', '<=', $calendarVisibleEnd->toDateString())
            ->whereDate('end_date', '>=', $calendarVisibleStart->toDateString())
            ->orderBy('start_date')->orderBy('name')->get();
        $calendarGrouped = Attendance::query()->withoutSchoolHolidays()
            ->select('attendance_date', 'status', DB::raw('COUNT(*) as total'))
            ->whereBetween('attendance_date', [$calendarStart->toDateString(), $calendarEnd->toDateString()])
            ->whereIn('status', ['HADIR', 'TERLAMBAT'])
            ->groupBy('attendance_date', 'status')->get();
        $calendarCounts = [];
        foreach ($calendarGrouped as $record) {
            $dateKey = $record->attendance_date instanceof Carbon ? $record->attendance_date->toDateString() : substr((string) $record->attendance_date, 0, 10);
            $calendarCounts[$dateKey][$record->status] = (int) $record->total;
        }
        $calendarCells = collect();
        for ($date = $calendarVisibleStart->copy(); $date->lte($calendarVisibleEnd); $date->addDay()) {
            $dateKey = $date->toDateString();
            $dayHolidays = $calendarHolidays->filter(fn ($holiday) => $holiday->start_date->toDateString() <= $dateKey && $holiday->end_date->toDateString() >= $dateKey)
                ->map(fn ($holiday) => ['id' => $holiday->id, 'name' => $holiday->name, 'category' => $holiday->category, 'description' => $holiday->description])->values();
            $calendarCells->push((object) [
                'day' => $date->day,
                'date' => $dateKey,
                'present' => $date->gte($calendarStart) && $date->lte($calendarEnd) ? ($calendarCounts[$dateKey]['HADIR'] ?? 0) : 0,
                'late' => $date->gte($calendarStart) && $date->lte($calendarEnd) ? ($calendarCounts[$dateKey]['TERLAMBAT'] ?? 0) : 0,
                'is_today' => $date->isSameDay($now),
                'is_in_month' => $date->month === $calendarStart->month && $date->year === $calendarStart->year,
                'holidays' => $dayHolidays,
            ]);
        }
        while ($calendarCells->count() % 7 !== 0) $calendarCells->push(null);
        $previousCalendarMonth = $calendarStart->copy()->subMonth()->format('Y-m');
        $nextCalendarMonth = $calendarStart->copy()->addMonth()->format('Y-m');
        $calendarMonthLabel = $calendarStart->locale('id')->translatedFormat('F Y');

        $holidayYear = $request->integer('holiday_year') ?: (int) $now->format('Y');
        $holidayCategory = in_array($request->query('holiday_category'), ['national', 'school'], true) ? $request->query('holiday_category') : '';
        $holidaySearch = trim((string) $request->query('holiday_search', ''));
        $holidayQuery = SchoolHoliday::query()->whereYear('start_date', $holidayYear)
            ->when($holidayCategory !== '', fn ($query) => $query->where('category', $holidayCategory))
            ->when($holidaySearch !== '', fn ($query) => $query->where(fn ($nested) => $nested->where('name', 'like', "%{$holidaySearch}%")->orWhere('description', 'like', "%{$holidaySearch}%")))
            ->orderBy('start_date')->orderBy('name');
        $holidayRows = $holidayQuery->get();
        $holidayYearRows = SchoolHoliday::whereYear('start_date', (int) $now->format('Y'))->where('is_active', true)->get();
        $countHolidayDays = fn ($rows) => $rows->sum(fn ($holiday) => $holiday->start_date->diffInDays($holiday->end_date) + 1);
        $monthHolidays = $calendarHolidays->filter(fn ($holiday) => $holiday->start_date->lte($calendarEnd) && $holiday->end_date->gte($calendarStart))->values();
        $upcomingHoliday = SchoolHoliday::where('is_active', true)->whereDate('end_date', '>=', $now->toDateString())->orderBy('start_date')->first();

        $classes = SchoolClass::withCount('students')->orderBy('grade')->orderBy('name')->get();
        $classGrouped = Attendance::query()->withoutSchoolHolidays()
            ->join('students', 'attendance.student_id', '=', 'students.id')
            ->select('students.class_id', 'attendance.status', DB::raw('COUNT(*) as total'))
            ->whereDate('attendance.attendance_date', $today)
            ->whereIn('attendance.status', ['HADIR', 'TERLAMBAT'])
            ->groupBy('students.class_id', 'attendance.status')->get();
        $classCounts = [];
        foreach ($classGrouped as $record) {
            $classCounts[$record->class_id][$record->status] = (int) $record->total;
        }
        $classToday = $classes->map(function (SchoolClass $class) use ($classCounts) {
            $totalStudents = (int) $class->students_count;
            $present = $classCounts[$class->id]['HADIR'] ?? 0;
            $late = $classCounts[$class->id]['TERLAMBAT'] ?? 0;
            return (object) [
                'id' => $class->id, 'name' => $class->name, 'grade' => $class->grade,
                'total_students' => $totalStudents, 'present_count' => $present, 'late_count' => $late,
                'present_percent' => $totalStudents ? round($present / $totalStudents * 100, 1) : 0,
                'late_percent' => $totalStudents ? round($late / $totalStudents * 100, 1) : 0,
            ];
        });

        $academicStartYear = $now->month >= 7 ? $now->year : $now->year - 1;
        $currentAcademicYear = $academicStartYear.'/'.($academicStartYear + 1);
        $requestedAcademicYear = (string) $request->query('report_academic_year', $currentAcademicYear);
        if (!preg_match('/^(\d{4})\/(\d{4})$/', $requestedAcademicYear, $academicMatch) || (int) $academicMatch[2] !== (int) $academicMatch[1] + 1) {
            $requestedAcademicYear = $currentAcademicYear;
            $academicMatch = [$requestedAcademicYear, (string) $academicStartYear, (string) ($academicStartYear + 1)];
        }
        $reportSemester = in_array($request->query('report_semester'), ['ganjil', 'genap'], true) ? $request->query('report_semester') : '';
        $reportMonth = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('report_month', '')) ? $request->query('report_month') : '';
        if ($reportMonth !== '') {
            $rangeStart = Carbon::createFromFormat('!Y-m', $reportMonth, 'Asia/Jakarta')->startOfMonth();
            $rangeEnd = $rangeStart->copy()->endOfMonth();
            $reportRangeLabel = $rangeStart->locale('id')->translatedFormat('F Y');
        } else {
            $firstYear = (int) $academicMatch[1];
            if ($reportSemester === 'ganjil') {
                $rangeStart = Carbon::create($firstYear, 7, 1, 0, 0, 0, 'Asia/Jakarta');
                $rangeEnd = Carbon::create($firstYear, 12, 31, 23, 59, 59, 'Asia/Jakarta');
                $reportRangeLabel = 'Semester Ganjil '.$requestedAcademicYear;
            } elseif ($reportSemester === 'genap') {
                $rangeStart = Carbon::create($firstYear + 1, 1, 1, 0, 0, 0, 'Asia/Jakarta');
                $rangeEnd = Carbon::create($firstYear + 1, 6, 30, 23, 59, 59, 'Asia/Jakarta');
                $reportRangeLabel = 'Semester Genap '.$requestedAcademicYear;
            } else {
                $rangeStart = Carbon::create($firstYear, 7, 1, 0, 0, 0, 'Asia/Jakarta');
                $rangeEnd = Carbon::create($firstYear + 1, 6, 30, 23, 59, 59, 'Asia/Jakarta');
                $reportRangeLabel = 'Tahun Ajaran '.$requestedAcademicYear;
            }
        }
        $reportClassId = $request->integer('report_class_id') ?: null;
        if ($reportClassId && !$classes->contains('id', $reportClassId)) $reportClassId = null;
        $reportStudentId = $request->integer('report_student_id') ?: null;
        $reportRowsQuery = Student::query()
            ->with('schoolClass')
            ->with(['attendances' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])->orderBy('attendance_date')->orderBy('entry_time')])
            ->withCount([
                'attendances as present_count' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])->where('status', 'HADIR'),
                'attendances as late_count' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', [$rangeStart->toDateString(), $rangeEnd->toDateString()])->where('status', 'TERLAMBAT'),
            ])
            ->when($reportClassId, fn ($query) => $query->where('class_id', $reportClassId))
            ->when($reportStudentId, fn ($query) => $query->whereKey($reportStudentId))
            ->orderBy('name');
        $reportRows = $reportRowsQuery->get();
        $reportRows->each(function (Student $student) {
            $total = (int) $student->present_count + (int) $student->late_count;
            $student->on_time_percent = $total ? round((int) $student->present_count / $total * 100, 1) : 0;
        });
        $reportTotals = [
            'present' => (int) $reportRows->sum('present_count'),
            'late' => (int) $reportRows->sum('late_count'),
            'students' => $reportRows->count(),
        ];
        $reportTotals['on_time_percent'] = ($reportTotals['present'] + $reportTotals['late'])
            ? round($reportTotals['present'] / ($reportTotals['present'] + $reportTotals['late']) * 100, 1) : 0;
        $reportFilters = array_filter([
            'report_class_id' => $reportClassId,
            'report_student_id' => $reportStudentId,
            'report_academic_year' => $requestedAcademicYear,
            'report_semester' => $reportSemester,
            'report_month' => $reportMonth,
        ], fn ($value) => $value !== null && $value !== '');
        $academicYearOptions = collect(range($academicStartYear - 4, $academicStartYear + 1))
            ->mapWithKeys(fn ($year) => [$year.'/'.($year + 1) => $year.'/'.($year + 1)]);

        return view('admin.index', [
            'classes' => $classes,
            'activeStudents' => Student::where('active', true)->orderBy('name')->get(['id','nis','name']),
            'students' => $studentQuery->paginate(10)->withQueryString(),
            'studentCount' => Student::count(),
            'studentClassId' => $studentClassId,
            'qrExportStudents' => Student::with('schoolClass:id,name')->where('active', true)->orderBy('name')->get()->map(fn (Student $student) => [
                'id' => $student->id, 'name' => $student->name, 'nis' => $student->nis,
                'class' => $student->schoolClass?->name ?? '—', 'qr_token' => $student->qr_token,
            ]),
            'studentSearch' => $studentSearch,
            'attendance' => $attendanceQuery->latest('recorded_at')->get(),
            'attendanceSearch' => $attendanceSearch,
            'attendanceAll' => $attendanceAll,
            'presentCount' => Attendance::withoutSchoolHolidays()->whereDate('attendance_date', $today)->where('status', 'HADIR')->count(),
            'lateCount' => Attendance::withoutSchoolHolidays()->whereDate('attendance_date', $today)->where('status', 'TERLAMBAT')->count(),
            'monthlyPresentCount' => $monthlyPresentCount,
            'monthlyLateCount' => $monthlyLateCount,
            'monthlyTotal' => $monthlyTotal,
            'monthlyOnTimePercent' => $monthlyTotal ? round($monthlyPresentCount / $monthlyTotal * 100, 1) : 0,
            'monthlyLatePercent' => $monthlyTotal ? round($monthlyLateCount / $monthlyTotal * 100, 1) : 0,
            'chartPeriod' => $chartPeriod,
            'chartLabels' => $chartLabels,
            'chartPresent' => $chartPresent,
            'chartLate' => $chartLate,
            'calendarMonthValue' => $calendarMonthValue,
            'calendarMonthLabel' => $calendarMonthLabel,
            'calendarHolidays' => $calendarHolidays,
            'holidayRows' => $holidayRows,
            'holidayYear' => $holidayYear,
            'holidayCategory' => $holidayCategory,
            'holidaySearch' => $holidaySearch,
            'holidaySummaryNational' => $countHolidayDays($holidayYearRows->where('category', 'national')),
            'holidaySummarySchool' => $countHolidayDays($holidayYearRows->where('category', 'school')),
            'upcomingHoliday' => $upcomingHoliday,
            'monthHolidays' => $monthHolidays,
            'calendarCells' => $calendarCells,
            'previousCalendarMonth' => $previousCalendarMonth,
            'nextCalendarMonth' => $nextCalendarMonth,
            'classToday' => $classToday,
            'reportRows' => $reportRows,
            'reportTotals' => $reportTotals,
            'reportRangeLabel' => $reportRangeLabel,
            'reportStart' => $rangeStart,
            'reportEnd' => $rangeEnd,
            'reportAcademicYear' => $requestedAcademicYear,
            'reportSemester' => $reportSemester,
            'reportMonth' => $reportMonth,
            'reportClassId' => $reportClassId,
            'reportStudentId' => $reportStudentId,
            'reportFilters' => $reportFilters,
            'academicYearOptions' => $academicYearOptions,
            'currentAcademicYear' => $currentAcademicYear,
            'reportStudentsForFilter' => Student::with('schoolClass')->orderBy('name')->get(),
            'schedule' => Schedule::latest('id')->first() ?? new Schedule(['scan_start_time' => '06:00:00', 'start_time' => '07:00:00']),
        ]);
    }
    public function storeStudent(Request $request)
    {
        $this->guardStaff();
        $data = $request->validate(['nis'=>'required|string|max:40|unique:students,nis','name'=>'required|string|max:120','gender'=>'required|in:Laki-laki,Perempuan','class_id'=>'required|exists:classes,id','active'=>'required|boolean','photo'=>'nullable|image|max:2048']);
        $data['qr_token'] = Str::random(32);
        $photo = $request->file('photo');
        if ($photo && config('filesystems.student_photos_in_database')) {
            $student = DB::transaction(function () use ($data, $photo) {
                $key = Str::random(40);
                $student = Student::create($data + ['photo_path' => 'database:'.$key]);
                DB::table('student_photos')->insert([
                    'key' => $key,
                    'student_id' => $student->id,
                    'mime_type' => $photo->getMimeType(),
                    'contents' => base64_encode($photo->getContent()),
                ]);

                return $student;
            });
        } else {
            if ($photo) {
                $data['photo_path'] = $photo->store('students', 'public');
            }
            $student = Student::create($data);
        }
        return back()->with('qr_created', $student->name.'|'.$student->qr_token);
    }
    public function updateStudent(Request $request, Student $student)
    {
        $this->guardStaff();
        $data = $request->validate(['nis'=>'required|string|max:40|unique:students,nis,'.$student->id,'name'=>'required|string|max:120','gender'=>'required|in:Laki-laki,Perempuan','class_id'=>'required|exists:classes,id','active'=>'required|boolean']);
        $student->update($data); return back()->with('success', 'Data siswa diperbarui.');
    }
    public function deleteStudent(Student $student)
    {
        $this->guardStaff();
        $student->update(['active' => false]);
        return back()->with('success', 'Siswa dinonaktifkan dan datanya tetap tersimpan.');
    }
    public function showStudentQr(Student $student)
    {
        $this->guardStaff();
        return back()->with('qr_created', $student->name.'|'.$student->qr_token);
    }
    public function recordQrExport(Request $request)
    {
        $this->guardStaff();
        $request->validate([
            'format' => ['required', 'in:png,pdf'],
            'count' => ['required', 'integer', 'min:1'],
        ]);

        return response()->noContent();
    }

    public function storeClass(Request $request)
    {
        $this->guardStaff(); $data = $request->validate(['name'=>'required|string|max:30|unique:classes,name','grade'=>'required|in:7,8,9']);
        SchoolClass::create($data); return back()->with('success', 'Kelas ditambahkan.');
    }
    public function updateClass(Request $request, SchoolClass $schoolClass)
    {
        $this->guardStaff(); $data = $request->validate(['name'=>'required|string|max:30|unique:classes,name,'.$schoolClass->id,'grade'=>'required|in:7,8,9']);
        $schoolClass->update($data); return back()->with('success', 'Nama kelas diperbarui.');
    }
    public function deleteClass(SchoolClass $schoolClass)
    {
        $this->guardStaff();
        if ($schoolClass->students()->exists()) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa. Pindahkan atau hapus data siswanya terlebih dahulu.');
        }
        $schoolClass->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }
    public function saveSchedule(Request $request)
    {
        $this->guardStaff();
        $data = $request->validate([
            'scan_start_time' => ['required', 'date_format:H:i'],
            'start_time' => ['required', 'date_format:H:i'],
            'checkout_start_time' => ['required', 'date_format:H:i'],
        ]);
        if ($data['start_time'] < $data['scan_start_time']) {
            return back()->withErrors(['start_time' => 'Batas tepat waktu harus sama dengan atau sesudah jam mulai absensi.'])->withInput();
        }
        if ($data['checkout_start_time'] <= $data['start_time']) {
            return back()->withErrors(['checkout_start_time' => 'Jam mulai absen pulang harus sesudah batas tepat waktu masuk.'])->withInput();
        }
        Schedule::create($data);
        return back()->with('success', 'Pengaturan jam absensi diperbarui.');
    }
    private function reportDataset(Request $request): array
    {
        $now = now('Asia/Jakarta');
        $academicStartYear = $now->month >= 7 ? $now->year : $now->year - 1;
        $academicYear = (string) $request->query('report_academic_year', $academicStartYear.'/'.($academicStartYear + 1));
        if (!preg_match('/^(\d{4})\/(\d{4})$/', $academicYear, $match) || (int) $match[2] !== (int) $match[1] + 1) {
            $academicYear = $academicStartYear.'/'.($academicStartYear + 1);
            $match = [$academicYear, (string) $academicStartYear, (string) ($academicStartYear + 1)];
        }
        $semester = in_array($request->query('report_semester'), ['ganjil', 'genap'], true) ? $request->query('report_semester') : '';
        $month = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $request->query('report_month', '')) ? $request->query('report_month') : '';
        if ($month !== '') {
            $start = Carbon::createFromFormat('!Y-m', $month, 'Asia/Jakarta')->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $rangeLabel = $start->locale('id')->translatedFormat('F Y');
        } else {
            $firstYear = (int) $match[1];
            if ($semester === 'ganjil') {
                $start = Carbon::create($firstYear, 7, 1, 0, 0, 0, 'Asia/Jakarta');
                $end = Carbon::create($firstYear, 12, 31, 23, 59, 59, 'Asia/Jakarta');
                $rangeLabel = 'Semester Ganjil '.$academicYear;
            } elseif ($semester === 'genap') {
                $start = Carbon::create($firstYear + 1, 1, 1, 0, 0, 0, 'Asia/Jakarta');
                $end = Carbon::create($firstYear + 1, 6, 30, 23, 59, 59, 'Asia/Jakarta');
                $rangeLabel = 'Semester Genap '.$academicYear;
            } else {
                $start = Carbon::create($firstYear, 7, 1, 0, 0, 0, 'Asia/Jakarta');
                $end = Carbon::create($firstYear + 1, 6, 30, 23, 59, 59, 'Asia/Jakarta');
                $rangeLabel = 'Tahun Ajaran '.$academicYear;
            }
        }
        $classId = $request->integer('report_class_id') ?: null;
        if ($classId && !SchoolClass::whereKey($classId)->exists()) $classId = null;
        $studentId = $request->integer('report_student_id') ?: null;
        if ($studentId && !Student::whereKey($studentId)->exists()) $studentId = null;
        $dateRange = [$start->toDateString(), $end->toDateString()];
        $students = Student::query()->with('schoolClass')
            ->with(['attendances' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', $dateRange)->orderBy('attendance_date')->orderBy('entry_time')])
            ->withCount([
                'attendances as present_count' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', $dateRange)->where('status', 'HADIR'),
                'attendances as late_count' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', $dateRange)->where('status', 'TERLAMBAT'),
                'attendances as sick_count' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', $dateRange)->where('status', 'SAKIT'),
                'attendances as permission_count' => fn ($query) => $query->withoutSchoolHolidays()->whereBetween('attendance_date', $dateRange)->where('status', 'IZIN'),
            ])
            ->when($classId, fn ($query) => $query->where('class_id', $classId))
            ->when($studentId, fn ($query) => $query->whereKey($studentId))
            ->orderBy('name')->get();
        $students->each(function (Student $student) {
            $total = (int) $student->present_count + (int) $student->late_count;
            $student->on_time_percent = $total ? round((int) $student->present_count / $total * 100, 1) : 0;
        });
        $present = (int) $students->sum('present_count');
        $late = (int) $students->sum('late_count');
        $total = $present + $late;
        $filters = array_filter([
            'report_class_id' => $classId,
            'report_student_id' => $studentId,
            'report_academic_year' => $academicYear,
            'report_semester' => $semester,
            'report_month' => $month,
        ], fn ($value) => $value !== null && $value !== '');

        return [
            'reportRows' => $students,
            'reportRangeLabel' => $rangeLabel,
            'reportStart' => $start,
            'reportEnd' => $end,
            'reportTotals' => [
                'present' => $present,
                'late' => $late,
                'sick' => (int) $students->sum('sick_count'),
                'permission' => (int) $students->sum('permission_count'),
                'students' => $students->count(),
                'on_time_percent' => $total ? round($present / $total * 100, 1) : 0,
            ],
            'reportFilters' => $filters,
        ];
    }

    public function report(Request $request)
    {
        $this->guardStaff();
        $data = $this->reportDataset($request);
        $path = tempnam(storage_path('app'), 'attendance-report-');
        $options = new \OpenSpout\Writer\XLSX\Options();
        $options->setPageSetup(new \OpenSpout\Writer\XLSX\Options\PageSetup(
            \OpenSpout\Writer\XLSX\Options\PageOrientation::LANDSCAPE,
            \OpenSpout\Writer\XLSX\Options\PaperSize::A4,
            null,
            1,
        ));
        $options->setPageMargin(new \OpenSpout\Writer\XLSX\Options\PageMargin(0.35, 0.35, 0.45, 0.35, 0.2, 0.2));
        $options->mergeCells(0, 1, 9, 1);
        $writer = new \OpenSpout\Writer\XLSX\Writer($options);
        try {
            $writer->openToFile($path);
            $sheet = $writer->getCurrentSheet();
            $sheet->setName('Rekap Absensi');
            $sheet->setSheetView((new \OpenSpout\Writer\XLSX\Entity\SheetView())->setFreezeRow(5)->setShowGridLines(false));
            $sheet->setPrintTitleRows('1:4');
            foreach ([7, 14, 27, 12, 9, 12, 9, 9, 15, 40] as $index => $width) $sheet->setColumnWidth($width, $index + 1);
            $title = (new \OpenSpout\Common\Entity\Style\Style())->setFontName('Aptos Display')->setFontSize(18)->setFontBold()->setFontColor('FFFFFF')->setBackgroundColor('102A56');
            $header = (new \OpenSpout\Common\Entity\Style\Style())->setFontBold()->setFontColor('FFFFFF')->setBackgroundColor('2563EB')->setCellAlignment(\OpenSpout\Common\Entity\Style\CellAlignment::CENTER)->setCellVerticalAlignment(\OpenSpout\Common\Entity\Style\CellVerticalAlignment::CENTER)->setShouldWrapText();
            $band = (new \OpenSpout\Common\Entity\Style\Style())->setBackgroundColor('F2F6FC')->setShouldWrapText();
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(['REKAP ABSENSI SISWA', '', '', '', '', '', '', '', '', ''], $title));
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues(['SMPN 3 KRAGILAN · '.$data['reportRangeLabel'], '', '', '', '', '', '', '', '', '']));
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues([
                'Hadir', $data['reportTotals']['present'], 'Terlambat', $data['reportTotals']['late'],
                'Sakit', $data['reportTotals']['sick'], 'Izin', $data['reportTotals']['permission'],
                'Tepat waktu', $data['reportTotals']['on_time_percent'].'%',
            ]));
            $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues([
                'No.', 'NIS', 'Nama Siswa', 'Kelas', 'Hadir', 'Terlambat', 'Sakit', 'Izin',
                'Tepat Waktu', 'Riwayat Absensi',
            ], $header));
            $excelRow = 4;
            foreach ($data['reportRows']->values() as $index => $student) {
                $history = $student->attendances->map(fn ($record) =>
                    $record->attendance_date->format('d/m/Y').' '.substr((string) $record->entry_time, 0, 5).' '.$record->status
                    .($record->exit_time ? ' (Pulang '.substr($record->exit_time, 0, 5).')' : '')
                )->implode('; ');
                $values = [
                    $index + 1,
                    $student->nis,
                    $student->name,
                    $student->schoolClass?->name ?? '-',
                    (int) $student->present_count,
                    (int) $student->late_count,
                    (int) $student->sick_count,
                    (int) $student->permission_count,
                    $student->on_time_percent.'%',
                    $history !== '' ? $history : 'Belum ada catatan',
                ];
                $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues($values, $index % 2 ? $band : null));
                $excelRow++;
            }
            $sheet->setAutoFilter(new \OpenSpout\Writer\AutoFilter(0, 4, 9, max(4, $excelRow)));
            $writer->close();
        } catch (\Throwable $exception) {
            try { $writer->close(); } catch (\Throwable) {}
            @unlink($path);
            throw $exception;
        }

        return response()->download($path, 'rekap-absensi-'.now('Asia/Jakarta')->format('Ymd-His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
    public function reportPrint(Request $request)
    {
        $this->guardStaff();
        return view('admin.report-print', $this->reportDataset($request));
    }

    public function reportPdf(Request $request)
    {
        $this->guardStaff();
        $data = $this->reportDataset($request);
        $rows = $data['reportRows']->values();
        $pages = $rows->chunk(28)->values();
        if ($pages->isEmpty()) $pages = collect([collect()]);
        $text = static function (int $x, int $y, int $size, string $value, string $color = '0.10 0.16 0.25'): string {
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
            $value = $ascii === false ? preg_replace('/[^\x20-\x7E]/', '?', $value) : $ascii;
            $value = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], (string) $value);
            return "BT /F1 {$size} Tf {$color} rg {$x} {$y} Td ({$value}) Tj ET\n";
        };
        $contents = [];
        foreach ($pages as $pageIndex => $pageRows) {
            $pageRows = $pageRows->values();
            $stream = "0.94 0.97 1 rg 28 532 786 38 re f\n";
            $stream .= $text(40, 548, 16, 'REKAP ABSENSI SISWA - SMPN 3 KRAGILAN', '0.05 0.20 0.48');
            $stream .= $text(40, 516, 10, $data['reportRangeLabel'].' | Diekspor '.now('Asia/Jakarta')->format('d-m-Y H:i').' WIB');
            $stream .= $text(40, 496, 9, 'Hadir: '.$data['reportTotals']['present'].'    Terlambat: '.$data['reportTotals']['late'].'    Sakit: '.$data['reportTotals']['sick'].'    Izin: '.$data['reportTotals']['permission'].'    Tepat waktu: '.$data['reportTotals']['on_time_percent'].'%');
            $stream .= "0.07 0.20 0.48 rg 35 461 772 20 re f\n";
            foreach ([[40, 'No.'], [70, 'NIS'], [170, 'Nama Siswa'], [390, 'Kelas'], [450, 'Hadir'], [505, 'Terlambat'], [580, 'Sakit'], [630, 'Izin'], [690, 'Tepat Waktu']] as [$x, $label]) $stream .= $text($x, 468, 8, $label, '1 1 1');
            $y = 447;
            foreach ($pageRows as $offset => $student) {
                if ($offset % 2 === 1) $stream .= "0.96 0.98 1 rg 35 ".($y - 4)." 772 15 re f\n";
                $number = $pageIndex * 28 + $offset + 1;
                foreach ([[40, (string) $number], [70, $student->nis], [170, mb_substr($student->name, 0, 32)], [390, $student->schoolClass?->name ?? '-'], [450, (string) $student->present_count], [505, (string) $student->late_count], [580, (string) $student->sick_count], [630, (string) $student->permission_count], [690, $student->on_time_percent.'%']] as [$x, $value]) $stream .= $text($x, $y, 8, (string) $value);
                $y -= 15;
            }
            $stream .= $text(690, 22, 8, 'Halaman '.($pageIndex + 1).' dari '.$pages->count());
            $contents[] = $stream;
        }
        $pdf = $this->assemblePdf($contents);
        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="rekap-absensi-'.now('Asia/Jakarta')->format('Ymd-His').'.pdf"',
        ]);
    }

    private function assemblePdf(array $pageContents): string
    {
        $pageCount = count($pageContents);
        $fontId = 3 + 2 * $pageCount;
        $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>'];
        $kids = [];
        foreach ($pageContents as $index => $content) {
            $pageId = 3 + 2 * $index;
            $contentId = $pageId + 1;
            $kids[] = $pageId.' 0 R';
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 {$fontId} 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = "<< /Length ".strlen($content)." >>\nstream\n{$content}endstream";
        }
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.$pageCount.' >>';
        $objects[$fontId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        ksort($objects);
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$object}\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($id = 1; $id <= count($objects); $id++) $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        $pdf .= 'trailer'."\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";
        return $pdf;
    }
    public function storeAttendance(Request $request)
    {
        $this->guardStaff();
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'attendance_date' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', 'in:HADIR,TERLAMBAT,SAKIT,IZIN'],
        ]);
        $now = now('Asia/Jakarta');
        $attendance = Attendance::updateOrCreate(
            ['student_id' => $data['student_id'], 'attendance_date' => $data['attendance_date']],
            ['entry_time' => $now->format('H:i:s'), 'status' => $data['status'], 'recorded_at' => $now],
        );
        Log::info('Status absensi dicatat admin', ['admin_id' => Auth::id(), 'attendance_id' => $attendance->id, 'status' => $data['status']]);
        return back()->with('success', 'Status '.$data['status'].' berhasil dicatat.');
    }

    public function editAttendance(Request $request, Attendance $attendance)
    {
        $this->guardStaff();
        $data = $request->validate(['status' => ['required', 'in:HADIR,TERLAMBAT,SAKIT,IZIN']]);
        $before = $attendance->status;
        $attendance->update($data);
        Log::info('Perubahan absensi oleh admin', ['admin_id' => Auth::id(), 'attendance_id' => $attendance->id, 'from' => $before, 'to' => $data['status']]);
        return back()->with('success', 'Perubahan absensi tercatat.');
    }
}
