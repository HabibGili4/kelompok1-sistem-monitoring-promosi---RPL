<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_campaign');
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->enum('jenis_campaign', ['Online', 'Offline', 'Hybrid'])->default('Online');
            $table->decimal('target_kpi_awal', 15, 2)->nullable();
            $table->decimal('alokasi_anggaran_awal', 15, 2)->nullable();
            $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
