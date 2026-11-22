<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('paket', function (Blueprint $table) {
            $table->decimal('panjang_cm', 6, 2)->nullable();
            $table->decimal('lebar_cm', 6, 2)->nullable();
            $table->decimal('tinggi_cm', 6, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('paket', fn(Blueprint $table) => $table->dropColumn(['panjang_cm', 'lebar_cm', 'tinggi_cm']));
    }
};
