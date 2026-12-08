<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['8A','8B','8C','8D','8E','9A','9B','9C','9D','9E'] as $name) {
            SchoolClass::firstOrCreate(['name' => $name], ['grade' => (int) $name[0]]);
        }
        if (class_exists(GradeSevenStudentsSeeder::class)) {
            $this->call(GradeSevenStudentsSeeder::class);
        }
        if (!Schedule::exists()) Schedule::create(['start_time' => '07:00']);
        $password = env('ADMIN_PASSWORD');
        if (!$password || $password === 'GantiPasswordAdmin123!') {
            throw new \RuntimeException('Set ADMIN_PASSWORD yang kuat di file .env sebelum menjalankan seeder.');
        }
        User::updateOrCreate(['email' => env('ADMIN_EMAIL', 'admin@smpn3kragilan.sch.id')], [
            'name' => 'Admin SMPN 3 Kragilan',
            'password' => Hash::make($password),
            'is_admin' => true,
        ]);
    }
}
