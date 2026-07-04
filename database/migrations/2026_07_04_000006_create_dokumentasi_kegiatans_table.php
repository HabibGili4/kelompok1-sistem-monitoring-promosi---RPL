<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumentasi_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_kegiatan');
            $table->date('tanggal_kegiatan');
            $table->string('lokasi');
            $table->string('pic_kegiatan');
            $table->decimal('anggaran_kegiatan', 15, 2)->default(0);
            $table->integer('jumlah_peserta')->default(0);
            $table->text('deskripsi_hasil')->nullable();
            $table->string('path_file')->nullable(); // path ke file yang diupload
            $table->enum('format_file', ['Foto', 'Video', 'Dokumen', 'Lainnya'])->default('Foto');
            $table->decimal('ukuran_file_mb', 8, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi_kegiatans');
    }
};
