<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paket_riwayat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paket_id')->constrained('paket')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Relasi: Melakukan
            $table->foreignId('kurir_id')->nullable()->constrained('kurir')->nullOnDelete(); // Relasi: Tercatat
            $table->string('status_dari', 20)->nullable(); // Null saat status awal 'diterima'
            $table->string('status_ke', 20);
            $table->enum('pelaku_peran', ['admin', 'kurir', 'sistem'])->default('admin');
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_riwayat');
    }
};
