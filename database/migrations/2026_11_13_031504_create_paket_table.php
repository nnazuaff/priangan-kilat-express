<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->string('no_resi', 20)->unique();

            // Relasi Master
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->unsignedTinyInteger('zona');
            $table->foreign('zona')->references('zona')->on('tarif_zona')->restrictOnDelete();
            $table->foreignId('kurir_id')->nullable()->constrained('kurir')->nullOnDelete();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete(); // Relasi: Mencatat
            $table->foreignId('disetor_oleh')->nullable()->constrained('users')->nullOnDelete(); // Relasi: Mencatat Setoran

            // Data Pengiriman & Penerima
            $table->date('tanggal_masuk')->index();
            $table->string('penerima_nama', 100);
            $table->string('penerima_telepon', 15);
            $table->text('penerima_alamat');
            $table->string('kota_tujuan', 100);
            $table->boolean('zona_manual')->default(false);

            // Berat, Layanan & Biaya (Snapshot Historis)
            $table->decimal('berat_kg', 8, 2)->nullable(); // Nullable untuk CSV tanpa berat
            $table->integer('berat_tagih')->nullable(); // Pembulatan ke atas min 1 kg
            $table->boolean('perlu_verifikasi')->default(false);
            $table->enum('layanan', ['reguler', 'express'])->default('reguler');
            $table->integer('tarif_per_kg')->default(0);
            $table->integer('ongkir')->default(0);
            $table->integer('nilai_cod')->default(0);
            $table->integer('biaya_cod')->default(0);

            // Status & Setoran COD
            $table->enum('status', [
                'diterima',
                'transit',
                'dikirim',
                'terkirim',
                'gagal_kirim',
                'retur',
            ])->default('diterima')->index();
            $table->unsignedTinyInteger('jumlah_gagal')->default(0);
            $table->timestamp('disetor_pada')->nullable(); // Null = belum disetor
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
