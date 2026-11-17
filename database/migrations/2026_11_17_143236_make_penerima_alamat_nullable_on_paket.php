<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paket', function (Blueprint $table) {
            $table->text('penerima_alamat')->nullable()->change();
            $table->integer('ongkir')->nullable()->change();
            $table->integer('tarif_per_kg')->nullable()->change();
            $table->integer('biaya_cod')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('paket', function (Blueprint $table) {
            $table->text('penerima_alamat')->nullable(false)->change();
            $table->integer('ongkir')->nullable(false)->default(0)->change();
            $table->integer('tarif_per_kg')->nullable(false)->default(0)->change();
            $table->integer('biaya_cod')->nullable(false)->default(0)->change();
        });
    }
};
