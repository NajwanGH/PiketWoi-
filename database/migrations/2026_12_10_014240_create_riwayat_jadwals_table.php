
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_jadwals', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('minggu_ke');
            $table->date('tanggal_mulai')->nullable();
            $table->json('data_jadwal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_jadwals');
    }
};
