<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'namaPasien',
        'tanggalLahir',
        'jenisKelamin',
        'alamat',
        'kota',
        'user_id'
    ];

    // relasi
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'idDokter'); 
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'idRuangan'); 
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    

    // hitung usia otomatis
    public function getUsiaAttribute()
    {
        return Carbon::parse($this->tanggalLahir)->age;
    }
}
