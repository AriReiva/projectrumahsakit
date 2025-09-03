<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'pasien_id',
        'keluhan',
        'request_tanggal',
        'status',
        'dokter_id',
        'ruangan_id',
        'tanggal_masuk',
        'tanggal_keluar',
        'penyakit'
    ];

    // Relasi ke User (pasien)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    

    // Relasi ke Dokter
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id'); // sesuaikan nama FK
    }

    public function pemeriksaan()
    {
        return $this->hasOne(Pemeriksaan::class, 'kunjungan_id');
    }


}
