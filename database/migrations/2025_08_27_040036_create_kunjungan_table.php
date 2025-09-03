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
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // pasien (relasi ke users)
            $table->text('keluhan');
            $table->date('tanggal_request');
            $table->enum('status', ['pending', 'diterima', 'dibatalkan', 'selesai'])->default('pending');
            $table->unsignedBigInteger('dokter_id')->nullable(); // diisi operator
            $table->timestamps();

            // $table->foreign('user_id')->references('id')->on('users');
            // $table->foreign('dokter_id')->references('id')->on('dokter');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
