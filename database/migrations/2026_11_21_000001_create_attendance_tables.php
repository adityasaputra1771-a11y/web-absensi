<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id(); $table->string('name')->unique(); $table->unsignedTinyInteger('grade'); $table->timestamps();
        });
        Schema::create('students', function (Blueprint $table) {
            $table->id(); $table->string('nis')->unique(); $table->string('name'); $table->foreignId('class_id')->constrained('classes')->cascadeOnUpdate(); $table->string('qr_token', 64)->unique(); $table->string('photo_path')->nullable(); $table->boolean('active')->default(true); $table->timestamps();
        });
        Schema::create('schedules', function (Blueprint $table) {
            $table->id(); $table->time('start_time')->default('07:00:00'); $table->timestamps();
        });
        Schema::create('attendance', function (Blueprint $table) {
            $table->id(); $table->foreignId('student_id')->constrained()->cascadeOnUpdate(); $table->date('attendance_date'); $table->time('entry_time'); $table->string('status', 20); $table->timestamp('recorded_at'); $table->timestamps(); $table->unique(['student_id', 'attendance_date']);
        });
        Schema::table('users', fn (Blueprint $table) => $table->boolean('is_admin')->default(false));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
        Schema::dropIfExists('attendance'); Schema::dropIfExists('schedules'); Schema::dropIfExists('students'); Schema::dropIfExists('classes');
    }
};
