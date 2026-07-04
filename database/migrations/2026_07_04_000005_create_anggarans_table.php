<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // pengaju
            $table->foreignId('approver_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('nominal_diajukan', 15, 2);
            $table->decimal('nominal_realisasi', 15, 2)->default(0);
            $table->decimal('sisa_saldo', 15, 2)->default(0); // auto-calc via observer
            $table->enum('status_workflow', [
                'Draft',
                'Submit',
                'Review',
                'Approve',
                'Realisasi',
                'Closed',
                'Tolak',
            ])->default('Draft');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('tanggal_pengajuan')->nullable();
            $table->timestamp('tanggal_approve')->nullable();
            $table->timestamp('tanggal_closed')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggarans');
    }
};
