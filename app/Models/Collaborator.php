<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collaborator extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario',
        'agencia',
        'cargo',
        'dni',
        'ruc',
        'telefono',
        'email',
        'sexo',
        'direccion',
        'referencia',
        'perfil',
        'nombre',
        'apellido',
        'estado',
    ];
}
