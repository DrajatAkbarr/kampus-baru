<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertemuan', function (Blueprint $table) {
            $table->id();
            $table->char('kode_mk', 6);
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->date('tanggal');
            $table->string('topik', 160)->nullable();
            $table->enum('status', ['dijadwalkan', 'selesai'])->default('dijadwalkan');
            $table->timestamps();
            $table->unique(['kode_mk', 'pertemuan_ke']);
            $table->index('tanggal');
            $table->foreign('kode_mk')->references('kode_mk')->on('mata_kuliah')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pertemuan');
    }
};
