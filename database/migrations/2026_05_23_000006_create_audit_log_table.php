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
        Schema::create('AUDIT_LOG', function (Blueprint $table) {
            $table->bigIncrements('ID_LOG');
            $table->string('AKSI', 50);
            $table->string('PENGGUNA', 50);
            $table->dateTime('WAKTU');
            $table->string('KETERANGAN', 200)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('AUDIT_LOG');
    }
};
