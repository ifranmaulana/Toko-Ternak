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
        Schema::create('PELANGGAN', function (Blueprint $table) {
            $table->bigIncrements('ID_PELANGGAN');
            $table->string('NAMA_PELANGGAN', 100);
            $table->string('TELEPON', 15)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('PELANGGAN');
    }
};
