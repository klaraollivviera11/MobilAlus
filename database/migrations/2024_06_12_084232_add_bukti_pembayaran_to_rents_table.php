<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('rents', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->after('status_sewa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('rents', function (Blueprint $table) {
            $table->dropColumn('bukti_pembayaran');
        });
    }
};
