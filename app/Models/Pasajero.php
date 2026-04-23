<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasajero extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'celular',
        'tipo_pasajero',
    ];
}
