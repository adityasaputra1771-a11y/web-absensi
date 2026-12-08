<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duty_teacher_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('login_id')->index();
            $table->string('teacher_name');
            $table->string('teacher_email');
            $table->string('action');
            $table->string('details')->nullable();
            $table->dateTime('occurred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duty_teacher_activities');
    }
};
