<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->char('nim', 12);
            $table->char('kode_mk', 6);
            $table->string('periode', 11);
            $table->timestamps();
            $table->unique(['nim', 'kode_mk', 'periode']);
            $table->index(['kode_mk', 'periode']);
            $table->foreign('nim')->references('nim')->on('mahasiswa')->cascadeOnDelete();
            $table->foreign('kode_mk')->references('kode_mk')->on('mata_kuliah')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};
