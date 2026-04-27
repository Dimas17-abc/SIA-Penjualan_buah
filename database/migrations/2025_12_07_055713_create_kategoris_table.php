<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kategoris', function (Blueprint $table) {
            // Jika belum ada field ini, tambahkan
            if (!Schema::hasColumn('kategoris', 'kode_kategori')) {
                $table->string('kode_kategori')->unique()->after('id');
            }
            
            if (!Schema::hasColumn('kategoris', 'aktif')) {
                $table->boolean('aktif')->default(true)->after('deskripsi');
            }
        });
    }

    public function down()
    {
        Schema::table('kategoris', function (Blueprint $table) {
            $table->dropColumn(['kode_kategori', 'aktif']);
        });
    }
};