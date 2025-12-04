<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pagu_anggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_unit_kerja')->constrained('unit_kerja');
            $table->foreignId('id_ppk')->constrained('ppk');
            $table->year('tahun_anggaran');
            $table->string('kode_kegiatan');
            $table->string('kode_output_kegiatan');
            $table->string('kode_komponen_utama');
            $table->string('kode_akun');
            $table->string('nama_kegiatan');
            $table->decimal('total_pagu', 15, 2);
            $table->decimal('pagu_terpakai', 15, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pagu_anggaran'); }
};