<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'agencia',
        'responsable',
        'telefono',
        'email',
        'direccion',
    ];

    public function capitals()
    {
        return $this->hasMany(Capital::class, 'agencia', 'agencia');
    }
}
