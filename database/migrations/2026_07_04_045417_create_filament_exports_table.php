<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('filament_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->nullOnDelete();
            $table->string('exporter');
            $table->text('completed_at')->nullable();
            $table->string('file_disk');
            $table->string('file_name');
            $table->integer('processed_rows')->default(0);
            $table->integer('total_rows')->default(0);
            $table->integer('successful_rows')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('filament_exports');
    }
};
