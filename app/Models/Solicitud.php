<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo', 'fecha', 'modalidad', 'titular', 'prestamo', 'fiador', 'estado'
    ];

    protected $casts = [
        'fecha' => 'date',
        'titular' => 'array',
        'prestamo' => 'array',
        'fiador' => 'array',
    ];
}

