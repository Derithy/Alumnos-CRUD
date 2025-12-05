<?php

namespace Database\Seeders;

use App\Models\Alumno;
use Illuminate\Database\Seeder;

class AlumnosSeeder extends Seeder
{
    public function run(): void
    {
        Alumno::create([
            'codigo' => '2023000001',
            'nombre' => 'Juan Pérez',
            'correo' => 'juan.perez@email.com',
            'fecha_nacimiento' => '2000-05-15',
            'sexo' => 'M',
            'carrera' => 'Ingeniería Informática',
        ]);

        Alumno::create([
            'codigo' => '2023000002',
            'nombre' => 'María García',
            'correo' => 'maria.garcia@email.com',
            'fecha_nacimiento' => '2001-08-22',
            'sexo' => 'F',
            'carrera' => 'Medicina',
        ]);

        Alumno::create([
            'codigo' => '2023000003',
            'nombre' => 'Carlos López',
            'correo' => 'carlos.lopez@email.com',
            'fecha_nacimiento' => '1999-11-30',
            'sexo' => 'M',
            'carrera' => 'Derecho',
        ]);

        Alumno::create([
            'codigo' => '2023000004',
            'nombre' => 'Ana Martínez',
            'correo' => 'ana.martinez@email.com',
            'fecha_nacimiento' => '2002-03-10',
            'sexo' => 'F',
            'carrera' => 'Administración',
        ]);

        Alumno::create([
            'codigo' => '2023000005',
            'nombre' => 'Pedro Rodríguez',
            'correo' => 'pedro.rodriguez@email.com',
            'fecha_nacimiento' => '2000-12-05',
            'sexo' => 'M',
            'carrera' => 'Arquitectura',
        ]);
    }
}