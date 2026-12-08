<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('school_holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('category', 24)->index();
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('source_year')->nullable();
            $table->text('source_url')->nullable();
            $table->timestamps();
        });

        $officialSources = [
            2026 => 'https://www.kemenkopmk.go.id/sites/default/files/pengumuman/2025-09/SKB%20Libur%20Nasional%20dan%20Cuti%20Bersama%20Tahun%202026.pdf',
            2027 => 'https://www2.kemenkopmk.go.id/sites/default/files/pengumuman/2026-09/SKB%20Libur%20Nasional%20dan%20Cuti%20Bersama%20Tahun%202027.pdf',
        ];
        $events = [
            ['2026-01-01','2026-01-01','Tahun Baru 2026 Masehi'],
            ['2026-01-16','2026-01-16','Isra Mikraj Nabi Muhammad S.A.W.'],
            ['2026-02-17','2026-02-17','Tahun Baru Imlek 2577 Kongzili'],
            ['2026-03-19','2026-03-19','Hari Suci Nyepi (Tahun Baru Saka 1948)'],
            ['2026-03-21','2026-03-22','Idul Fitri 1447 Hijriah'],
            ['2026-04-03','2026-04-03','Wafat Yesus Kristus'],
            ['2026-04-05','2026-04-05','Kebangkitan Yesus Kristus (Paskah)'],
            ['2026-05-01','2026-05-01','Hari Buruh Internasional'],
            ['2026-05-14','2026-05-14','Kenaikan Yesus Kristus'],
            ['2026-05-27','2026-05-27','Idul Adha 1447 Hijriah'],
            ['2026-05-31','2026-05-31','Hari Raya Waisak 2570 BE'],
            ['2026-06-01','2026-06-01','Hari Lahir Pancasila'],
            ['2026-06-16','2026-06-16','1 Muharam Tahun Baru Islam 1448 Hijriah'],
            ['2026-08-17','2026-08-17','Proklamasi Kemerdekaan'],
            ['2026-08-25','2026-08-25','Maulid Nabi Muhammad S.A.W.'],
            ['2026-12-25','2026-12-25','Kelahiran Yesus Kristus'],
            ['2027-01-01','2027-01-01','Tahun Baru 2027 Masehi'],
            ['2027-01-05','2027-01-05','Isra Mikraj Nabi Muhammad S.A.W. 1448 Hijriah'],
            ['2027-02-06','2027-02-06','Tahun Baru Imlek 2578 Kongzili'],
            ['2027-03-08','2027-03-08','Hari Suci Nyepi (Tahun Baru Saka 1949)'],
            ['2027-03-10','2027-03-11','Idul Fitri 1448 Hijriah'],
            ['2027-03-26','2027-03-26','Wafat Yesus Kristus'],
            ['2027-03-28','2027-03-28','Kebangkitan Yesus Kristus (Paskah)'],
            ['2027-05-01','2027-05-01','Hari Buruh Internasional'],
            ['2027-05-06','2027-05-06','Kenaikan Yesus Kristus'],
            ['2027-05-17','2027-05-17','Idul Adha 1448 Hijriah'],
            ['2027-05-20','2027-05-20','Hari Raya Waisak 2571 BE'],
            ['2027-06-01','2027-06-01','Hari Lahir Pancasila'],
            ['2027-06-06','2027-06-06','1 Muharam Tahun Baru Islam 1449 Hijriah'],
            ['2027-08-15','2027-08-15','Maulid Nabi Muhammad S.A.W.'],
            ['2027-08-17','2027-08-17','Proklamasi Kemerdekaan'],
            ['2027-12-25','2027-12-25','Kelahiran Yesus Kristus'],
            ['2027-12-26','2027-12-26','Isra Mikraj Nabi Muhammad S.A.W. 1449 Hijriah'],
        ];
        $now = now();
        foreach ($events as [$start, $end, $name]) {
            $year = (int) substr($start, 0, 4);
            DB::table('school_holidays')->insert([
                'name' => $name, 'category' => 'national', 'start_date' => $start, 'end_date' => $end,
                'description' => 'Hari libur nasional sesuai SKB 3 Menteri.', 'is_active' => true,
                'source_year' => $year, 'source_url' => $officialSources[$year],
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_holidays');
    }
};
