<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pasien;
use App\Models\Dokter;

class Administrasi extends Model
{
    use HasFactory;

    protected $table = 'administrasis';
    protected $primaryKey = 'id';
    protected $dates = ['tanggal'];
    public $timestamps = true;

    // HARUS SAMA DENGAN DATABASE
    protected $fillable = [
        'kode_administrasi',
        'nama_administrasi', 
        'biaya',
        'tanggal',
        'status',

        // optional / nullable
        'poli',
        'keluhan',
        'diagnosis',
        'pasien_id',
        'dokter_id',
    ];

    // RELASI PASIEN
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    // RELASI DOKTER
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }
}
