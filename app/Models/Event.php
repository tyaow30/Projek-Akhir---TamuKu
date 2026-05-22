<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{

    use HasFactory;
    protected $fillable = [
        'nama_acara',
        'tanggal_acara',
        'slug'
    ];

    public function tamus()
    {
        return $this->hasMany(Tamu::class);
    }
}

