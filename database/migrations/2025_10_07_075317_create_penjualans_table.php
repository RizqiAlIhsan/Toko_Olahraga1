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
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('no_transaksi')->unique();
            $table->date('tanggal_penjualan');
            $table->unsignedBigInteger('total_harga');
            $table->unsignedBigInteger('total_bayar')->default(0);
            $table->unsignedBigInteger('kembalian')->default(0);
            $table->enum('status', ['pending', 'selesai', 'batal'])->default('selesai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
