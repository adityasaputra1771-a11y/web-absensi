<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_photos', function (Blueprint $table) {
            $table->string('key', 40)->primary();
            $table->foreignId('student_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('mime_type', 64);
            $table->longText('contents');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_photos');
    }
};
