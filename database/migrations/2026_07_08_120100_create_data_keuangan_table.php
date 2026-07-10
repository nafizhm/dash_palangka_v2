<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_keuangan', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_urut')->nullable();
            $table->string('nama')->nullable();
            $table->string('nomor_kavling_unit')->nullable();
            $table->decimal('harga_jual', 18, 2)->nullable();
            $table->decimal('dp', 18, 2)->nullable();
            $table->decimal('angsuran_unit', 18, 2)->nullable();
            $table->unsignedInteger('tenor_unit')->nullable();
            $table->decimal('angsuran_masuk_unit', 18, 2)->nullable();
            $table->decimal('sisa_angsuran_unit', 18, 2)->nullable();
            $table->string('bulan_lunas')->nullable();
            $table->decimal('biaya_bn', 18, 2)->nullable();
            $table->decimal('cicilan_bn', 18, 2)->nullable();
            $table->unsignedInteger('tenor_bn')->nullable();
            $table->decimal('uang_masuk_bn', 18, 2)->nullable();
            $table->decimal('sisa_angsuran_bn', 18, 2)->nullable();
            $table->unsignedInteger('excel_row')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_keuangan');
    }
};
