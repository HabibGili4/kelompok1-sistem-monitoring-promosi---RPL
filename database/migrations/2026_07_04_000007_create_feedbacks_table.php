<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('isi_feedback');
            $table->timestamp('tanggal_feedback')->nullable();
            $table->boolean('is_locked')->default(false); // terkunci setelah submit
            $table->timestamps();
            // NO softDeletes — locked feedback tidak boleh dihapus
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
