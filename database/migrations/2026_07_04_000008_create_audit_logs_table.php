<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('jenis_aktivitas', [
                'Login',
                'Create',
                'Edit',
                'Delete',
                'Approval',
                'Reject',
                'Export',
                'Feedback',
                'System',
            ]);
            $table->string('nama_modul'); // Campaign, Anggaran, Matrik, KPI, dll
            $table->json('data_before')->nullable();  // NULL untuk Create/Login
            $table->json('data_after')->nullable();   // NULL untuk Delete
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('timestamp')->useCurrent();

            // APPEND ONLY — tidak ada softDeletes, tidak ada updated_at
            // Primary key auto-increment sudah cukup untuk urutan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
