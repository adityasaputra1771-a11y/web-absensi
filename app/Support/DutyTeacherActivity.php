<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DutyTeacherActivity
{
    public static function start(Request $request, User $teacher, string $action = 'Login'): int
    {
        $loginId = DB::table('duty_teacher_logins')->insertGetId([
            'user_id' => $teacher->id,
            'logged_in_at' => now('Asia/Jakarta')->toDateTimeString(),
        ]);
        $request->session()->put('duty_teacher_login_id', $loginId);
        self::record($teacher, $loginId, $action);

        return $loginId;
    }

    public static function record(User $teacher, int $loginId, string $action, ?string $details = null): void
    {
        DB::table('duty_teacher_activities')->insert([
            'login_id' => $loginId,
            'teacher_name' => $teacher->name,
            'teacher_email' => $teacher->email,
            'action' => $action,
            'details' => $details,
            'occurred_at' => now('Asia/Jakarta')->toDateTimeString(),
        ]);
    }
}
