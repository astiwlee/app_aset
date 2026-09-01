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
        schema::create('lokasi',function(Blueprint $table){
            $table->BigIncrements('lokasi_id');
            $table->string('nama_lokasi');
            $table->string('ruangan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropifExists('lokasi');
    }
};




// kalau mau tambah lantai dan gedung nanti tambahin aja jika mau lengkap, ini dibuatnya aku versi utama makannya hanya ada nama lokasi, ruangan dan keterangan