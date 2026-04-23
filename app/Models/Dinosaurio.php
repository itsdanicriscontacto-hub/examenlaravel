<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dinosaurio extends Model
{
    protected $fillable = [
        'nombre',
        'especie',
        'peso',
        'peligro',
    ];
}
