<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_lapangan', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_urut')->nullable();
            $table->string('nama')->nullable();
            $table->string('nomor_kavling_unit')->nullable();
            $table->decimal('rab', 18, 2)->nullable();
            $table->decimal('realisasi_biaya', 18, 2)->nullable();
            $table->decimal('efisiensi', 10, 2)->nullable();
            $table->string('mulai_pembangunan')->nullable();
            $table->string('patok')->nullable();
            $table->string('plang')->nullable();
            $table->string('bonus')->nullable();
            $table->string('selesai_pembangunan')->nullable();
            $table->unsignedInteger('excel_row')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_lapangan');
    }
};
