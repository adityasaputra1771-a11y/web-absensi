<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->time('scan_start_time')->default('06:00:00');
        });

        Schema::table('attendance', function (Blueprint $table) {
            $table->index('attendance_date', 'attendance_date_index');
        });
    }

    public function down(): void
    {
        Schema::table('attendance', function (Blueprint $table) {
            $table->dropIndex('attendance_date_index');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn('scan_start_time');
        });
    }
};
