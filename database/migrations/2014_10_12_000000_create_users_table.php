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
        Schema::create('USERS', function (Blueprint $table) {
            $table->bigIncrements('ID_USER');
            $table->string('USERNAME', 50)->unique();
            $table->string('PASSWORD', 100);
            $table->string('ROLE', 20);
            $table->string('NAMA_LENGKAP', 100);
            $table->timestamp('CREATED_AT')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('USERS');
    }
};
