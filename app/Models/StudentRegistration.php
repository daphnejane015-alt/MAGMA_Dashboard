<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRegistration extends Model
{
    use HasFactory;

    protected $table = 'student_registrations';

    protected $fillable = [
        'nama_pelatih',
        'no_telefon_pelatih',
        'no_telefon_bapa',
        'no_telefon_ibu',
        'nama_pusat_bertauliah',
        'program_pilihan',
        'tarikh_pendaftaran',
        'alamat_surat_menyurat',
        'negeri',
        'jumlah_yuran_pendaftaran',
        'jumlah_pra_pendaftaran',
        'status',
        'nama_pa',
        'nama_pengurus',
        'notes',
    ];

    protected $casts = [
        'tarikh_pendaftaran' => 'datetime',
        'jumlah_yuran_pendaftaran' => 'decimal:2',
        'jumlah_pra_pendaftaran' => 'decimal:2',
    ];
}
