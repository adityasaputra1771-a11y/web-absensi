<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\URL;
class Student extends Model {
    protected $fillable = ['nis', 'name', 'gender', 'class_id', 'qr_token', 'photo_path', 'active'];
    protected $hidden = ['qr_token'];
    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }

    public function photoUrl(): ?string
    {
        if (!$this->photo_path) {
            return null;
        }

        if (str_starts_with($this->photo_path, 'database:')) {
            return URL::temporarySignedRoute('students.photo', now()->addMinutes(5), [
                'photo' => substr($this->photo_path, strlen('database:')),
            ]);
        }

        return asset('storage/'.$this->photo_path);
    }
}
