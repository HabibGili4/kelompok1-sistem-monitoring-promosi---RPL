<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matrik_iklan_harians', function (Blueprint $table) {
            $table->index('tanggal_input');
        });

        Schema::table('anggarans', function (Blueprint $table) {
            $table->index('status_workflow');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index('timestamp');
            $table->index(['jenis_aktivitas', 'nama_modul']);
        });
    }

    public function down(): void
    {
        Schema::table('matrik_iklan_harians', function (Blueprint $table) {
            $table->dropIndex(['tanggal_input']);
        });

        Schema::table('anggarans', function (Blueprint $table) {
            $table->dropIndex(['status_workflow']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['timestamp']);
            $table->dropIndex(['jenis_aktivitas', 'nama_modul']);
        });
    }
};
