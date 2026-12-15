<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->char('kode_mk', 6)->primary();
            $table->string('nama_mk', 120);
            $table->unsignedTinyInteger('sks');
            $table->string('prodi', 60)->index();
            $table->foreignId('dosen_id')->constrained('dosen')->restrictOnDelete();
            $table->unsignedTinyInteger('semester');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_kuliah');
    }
};
