<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SchoolHolidayController;
use App\Http\Controllers\DutyTeacherController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\StudentPhotoController;
use App\Http\Middleware\RecordDutyTeacherActivity;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('attendance.scanner'))->name('scanner');
Route::post('/api/attendance/scan', [AttendanceController::class, 'scan'])->middleware(['throttle:30,1', RecordDutyTeacherActivity::class])->name('attendance.scan');
Route::get('/api/attendance/recent', [AttendanceController::class, 'recent']);
Route::get('/api/attendance/status', [AttendanceController::class, 'todayStatus']);
Route::get('/student-photos/{photo}', [StudentPhotoController::class, 'show'])->whereAlphaNumeric('photo')->name('students.photo');

Route::get('/piket', [DutyTeacherController::class, 'index'])->middleware(['auth', RecordDutyTeacherActivity::class])->name('duty.index');
Route::patch('/piket/absensi/{student}', [DutyTeacherController::class, 'setAttendance'])->middleware(['auth', RecordDutyTeacherActivity::class])->name('duty.attendance.update');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::middleware(['auth', RecordDutyTeacherActivity::class])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/guru-piket', [DutyTeacherController::class, 'manage'])->name('duty.index');
        Route::post('/guru-piket', [DutyTeacherController::class, 'store'])->name('duty.store');
        Route::patch('/guru-piket/{teacher}', [DutyTeacherController::class, 'update'])->name('duty.update');
        Route::delete('/guru-piket/{teacher}', [DutyTeacherController::class, 'destroy'])->name('duty.destroy');
        Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
        Route::get('/students/import-template.xlsx', [StudentImportController::class, 'template'])->name('students.import.template');
        Route::post('/students/import', [StudentImportController::class, 'store'])->name('students.import');
        Route::post('/students/{student}/qr', [AdminController::class, 'showStudentQr'])->name('students.qr');
        Route::patch('/students/{student}', [AdminController::class, 'updateStudent'])->name('students.update');
        Route::delete('/students/{student}', [AdminController::class, 'deleteStudent'])->name('students.delete');
        Route::post('/qr-export', [AdminController::class, 'recordQrExport'])->name('qr.export');
        Route::post('/classes', [AdminController::class, 'storeClass'])->name('classes.store');
        Route::patch('/classes/{schoolClass}', [AdminController::class, 'updateClass'])->name('classes.update');
        Route::delete('/classes/{schoolClass}', [AdminController::class, 'deleteClass'])->name('classes.delete');
        Route::post('/attendance', [AdminController::class, 'storeAttendance'])->name('attendance.store');
        Route::post('/schedule', [AdminController::class, 'saveSchedule'])->name('schedule.save');
        Route::post('/holidays', [SchoolHolidayController::class, 'store'])->name('holidays.store');
        Route::put('/holidays/{schoolHoliday}', [SchoolHolidayController::class, 'update'])->name('holidays.update');
        Route::delete('/holidays/{schoolHoliday}', [SchoolHolidayController::class, 'destroy'])->name('holidays.destroy');
        Route::get('/report.xlsx', [AdminController::class, 'report'])->name('report');
        Route::get('/report.pdf', [AdminController::class, 'reportPdf'])->name('report.pdf');
        Route::get('/report/print', [AdminController::class, 'reportPrint'])->name('report.print');
        Route::post('/attendance/{attendance}/edit', [AdminController::class, 'editAttendance'])->name('attendance.edit');
    });
});
