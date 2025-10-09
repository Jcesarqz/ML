<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo',
        'nombre',
        'apellido',
        'dni',
        'ruc',
        'telefono1',
        'telefono2',
        'email',
        'sbs',
        'sexo',
        'departamento',
        'provincia',
        'distrito',
        'conyuge',
        'direccion',
        'referencia',
        'ubicacion',
        'estado',
    ];
}
