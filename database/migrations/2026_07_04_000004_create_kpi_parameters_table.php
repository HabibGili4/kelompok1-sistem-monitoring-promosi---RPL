<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_parameters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
            $table->string('nama_indikator'); // CTR, ROI, CPL, CPA, Reach, Impression, dll
            $table->text('rumus_formula')->nullable(); // Text untuk rumus matematika custom
            $table->decimal('target_kuantitatif', 15, 2)->nullable();
            $table->enum('periode', ['Harian', 'Mingguan', 'Bulanan', 'Keseluruhan'])->default('Bulanan');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_parameters');
    }
};
