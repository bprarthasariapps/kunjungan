<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'nama_event',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active'
    ];

    public function permohonans()
    {
        return $this->hasMany(Permohonan::class);
    }

    protected static function boot()
{
    parent::boot();

    static::creating(function ($event) {
        // Buat slug unik
        $event->slug = Str::slug($event->nama_event) . '-' . Str::random(6);

        // Buat link form otomatis
        $event->link_form = url('/form/' . $event->slug);
    });
}
}
