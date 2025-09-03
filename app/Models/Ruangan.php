<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $table = 'ruangan';

    protected $fillable = [
        'kodeRuangan',
        'namaRuangan',
        'dayaTampung',
        'lokasi',
    ];

    public function dokters()
    {
        return $this->hasMany(Dokter::class, 'ruangan_id', 'id');
    }

    public function kunjungan() {
        return $this->hasMany(Kunjungan::class, 'ruangan_id');
    }

    
}
