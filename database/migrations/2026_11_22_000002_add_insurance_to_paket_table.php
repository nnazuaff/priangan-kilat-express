<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('paket', function (Blueprint $table) {
            $table->integer('nilai_barang')->nullable();
            $table->integer('biaya_asuransi')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('paket', fn(Blueprint $table) => $table->dropColumn(['nilai_barang', 'biaya_asuransi']));
    }
};
