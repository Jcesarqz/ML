<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aporte extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario',
        'motivo',
        'monto',
        'condicion',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected $appends = ['fecha'];

    public function getFechaAttribute()
    {
        return $this->created_at ? $this->created_at->format('Y-m-d') : null;
    }
}
