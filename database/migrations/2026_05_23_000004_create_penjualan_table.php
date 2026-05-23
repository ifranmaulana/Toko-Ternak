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
        Schema::create('PENJUALAN', function (Blueprint $table) {
            $table->unsignedBigInteger('ID_PENJUALAN')->primary();
            $table->unsignedBigInteger('ID_PELANGGAN');
            $table->dateTime('TANGGAL_TRANS');
            $table->decimal('TOTAL_HARGA', 12, 2);

            $table->foreign('ID_PELANGGAN')->references('ID_PELANGGAN')->on('PELANGGAN')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('PENJUALAN');
    }
};
