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
        Schema::create('rents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('nama_lengkap');
            $table->string('nomor_telepon');
            $table->string('alamat_lengkap');
            $table->string('ktp');
            $table->string('sim');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');
            $table->time('waktu_pickup'); // Perbaiki disini
            $table->decimal('total', 15, 2);
            $table->string('pembayaran');
            $table->string('status_pembayaran');
            $table->string('status_sewa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rents');
    }
};
