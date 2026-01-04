<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    use HasFactory;

    protected $table = 'polis';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'deskripsi',
        'biaya',
        'dokter_id',
    ];
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }
}
