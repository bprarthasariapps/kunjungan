<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permohonan extends Model
{
    use HasFactory;

    protected $fillable = [
    'nama',
    'akun_sosmed',
    'nomor_hp',
    'alamat',
    'pekerjaan',
    'status',
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
