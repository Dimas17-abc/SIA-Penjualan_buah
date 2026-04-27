<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('produks', function (Blueprint $table) {
            // Ubah kategori_id menjadi nullable
            $table->foreignId('kategori_id')->nullable()->change()->constrained('kategoris')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable(false)->change();
        });
    }
};