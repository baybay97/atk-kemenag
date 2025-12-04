<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('detail_pengajuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengajuan')->constrained('pengajuan')->onDelete('cascade');
            $table->foreignId('id_barang_atk')->constrained('barang_atk');
            $table->integer('jumlah_diminta');
            $table->integer('jumlah_disetujui')->nullable();
            $table->decimal('harga_satuan_saat_pengajuan', 15, 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('detail_pengajuan'); }
};