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
        Schema::create('data_admin', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_urut')->nullable();
            $table->string('nama')->nullable();
            $table->string('nomor_kavling_unit')->nullable();
            $table->string('luas_kavling_type_unit')->nullable();
            $table->string('no_telpon')->nullable();
            $table->string('tanggal_akad')->nullable();
            $table->string('skema_pembelian')->nullable();
            $table->string('serah_terima_lahan')->nullable();
            $table->string('serah_terima_shm')->nullable();
            $table->string('paket_non_paket_bn')->nullable();
            $table->text('link_arsip_foto_dokumen')->nullable();
            $table->unsignedInteger('excel_row')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_admin');
    }
};
