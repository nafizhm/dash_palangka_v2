<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_legal', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_urut')->nullable();
            $table->string('nama')->nullable();
            $table->string('nomor_kavling_unit')->nullable();
            $table->string('pbg')->nullable();
            $table->string('slf')->nullable();
            $table->string('nama_shm_induk')->nullable();
            $table->string('pecah_shm')->nullable();
            $table->string('bphtb')->nullable();
            $table->string('pph')->nullable();
            $table->string('ajb')->nullable();
            $table->string('serah_terima_shm')->nullable();
            $table->unsignedInteger('excel_row')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_legal');
    }
};
