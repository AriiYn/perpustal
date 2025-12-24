<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->bigIncrements('id_buku');
            $table->string('img_buku');
            $table->string('judul_buku');
            $table->unsignedBigInteger('id_kategori');
            $table->unsignedBigInteger('id_penerbit');
            $table->string('pengarang');
            $table->year('tahun_terbit');
            $table->timestamp('tgl_ditambahkan')->nullable();
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
