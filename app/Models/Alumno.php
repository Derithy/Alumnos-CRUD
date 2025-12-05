<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumno extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'codigo',
        'nombre', 
        'correo',
        'fecha_nacimiento',
        'sexo',
        'carrera'
    ];
}