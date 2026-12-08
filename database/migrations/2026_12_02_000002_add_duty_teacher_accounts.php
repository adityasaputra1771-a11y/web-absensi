<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_duty_teacher')->default(false);
            $table->boolean('duty_teacher_active')->default(false);
        });

        Schema::create('duty_teacher_logins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('logged_in_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duty_teacher_logins');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['is_duty_teacher', 'duty_teacher_active']));
    }
};
