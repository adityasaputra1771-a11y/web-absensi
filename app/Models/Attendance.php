<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
class Attendance extends Model {
    protected $table = 'attendance'; protected $fillable = ['student_id', 'attendance_date', 'entry_time', 'status', 'recorded_at'];
    protected $casts = ['attendance_date' => 'date', 'recorded_at' => 'datetime'];
    public function scopeWithoutSchoolHolidays(Builder $query): Builder {
        return $query->whereNotExists(function ($subquery) {
            $subquery->selectRaw('1')->from('school_holidays')
                ->where('school_holidays.is_active', true)
                ->whereColumn('school_holidays.start_date', '<=', 'attendance.attendance_date')
                ->whereColumn('school_holidays.end_date', '>=', 'attendance.attendance_date');
        });
    }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
}
