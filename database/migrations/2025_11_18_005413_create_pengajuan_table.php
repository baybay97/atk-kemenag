<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            
            // --- TAMBAHKAN BARIS INI ---
            $table->foreignId('id_unit_kerja')->constrained('unit_kerja'); 
            // ---------------------------

            $table->foreignId('id_pegawai_pembuat')->constrained('users');
            $table->foreignId('id_pagu_anggaran')->constrained('pagu_anggaran');
            
            $table->string('nomor_surat')->nullable();
            $table->date('tanggal_pengajuan');
            
            $table->enum('status', [
                'Draft', 
                'Menunggu Verifikasi Keuangan', 
                'Disetujui Keuangan', 
                'Selesai', 
                'Ditolak'
            ])->default('Draft');
            
            $table->string('file_ttd_kasi')->nullable();
            $table->text('catatan_keuangan')->nullable();
            
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pengajuan'); }
};