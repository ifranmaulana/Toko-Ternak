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
        Schema::create('DETAIL_PENJUALAN', function (Blueprint $table) {
            $table->bigIncrements('ID_DETAIL');
            $table->unsignedBigInteger('ID_PENJUALAN');
            $table->unsignedBigInteger('ID_PAKAN');
            $table->integer('JUMLAH');
            $table->decimal('SUBTOTAL', 12, 2);

            $table->foreign('ID_PENJUALAN')->references('ID_PENJUALAN')->on('PENJUALAN')->onDelete('cascade');
            $table->foreign('ID_PAKAN')->references('ID_PAKAN')->on('PAKAN')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DETAIL_PENJUALAN');
    }
};
