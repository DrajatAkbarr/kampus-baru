<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->char('nim', 12)->nullable()->unique()->after('role');
            $table->foreignId('dosen_id')->nullable()->unique()->after('nim')->constrained('dosen')->nullOnDelete();
            $table->foreign('nim')->references('nim')->on('mahasiswa')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['nim']);
            $table->dropForeign(['dosen_id']);
            $table->dropColumn(['nim', 'dosen_id']);
        });
    }
};
