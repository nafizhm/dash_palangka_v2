<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_crm', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_urut')->nullable();
            $table->string('nama')->nullable();
            $table->string('nomor_kavling_unit')->nullable();
            $table->string('tanggal_akad_bn')->nullable();
            $table->string('status_akad_bn')->nullable();
            $table->text('komplain')->nullable();
            $table->unsignedInteger('excel_row')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_crm');
    }
};
