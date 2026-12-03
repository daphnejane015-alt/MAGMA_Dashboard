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
        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelatih'); // 1. Nama Pelatih
            $table->string('no_telefon_pelatih', 30); // 2. No. Telefon Pelatih
            $table->string('no_telefon_bapa', 30)->nullable(); // 3. No. Telefon Bapa (pelajar)
            $table->string('no_telefon_ibu', 30)->nullable(); // 4. No. Telefon Ibu (pelajar)
            $table->string('nama_pusat_bertauliah'); // 5. Nama Pusat Bertauliah
            $table->string('program_pilihan'); // 6. Program Pilihan
            $table->date('tarikh_pendaftaran'); // 7. Tarikh Pendaftaran
            $table->text('alamat_surat_menyurat'); // 8. Alamat Surat Menyurat
            $table->decimal('jumlah_pra_pendaftaran', 10, 2)->default(0.00); // 9. Jumlah Pra Pendaftaran (RM)
            $table->string('nama_pa'); // 10. Nama PA
            $table->string('nama_pengurus'); // 11. Nama Pengurus
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
    }
};
