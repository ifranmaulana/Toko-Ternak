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
        Schema::create('PAKAN', function (Blueprint $table) {
            $table->bigIncrements('ID_PAKAN');
            $table->unsignedBigInteger('ID_KATEGORI');
            $table->string('NAMA_PAKAN', 100);
            $table->integer('STOK');
            $table->decimal('HARGA', 12, 2);

            $table->foreign('ID_KATEGORI')->references('ID_KATEGORI')->on('KATEGORI')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('PAKAN');
    }
};
