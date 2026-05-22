<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'instansi',
        'no_telp',
        'jumlah_undangan',
        'status',
        'waktu_datang',
        'foto',
        'token',
        'event_id'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}