<?php

use App\Models\Alumno;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('se listan alumnos correctamente', function () {
    $alumno1 = Alumno::factory()->create(['codigo' => '2023000001']);
    $alumno2 = Alumno::factory()->create(['codigo' => '2023000002']);
    
    $this->get('/alumnos')
         ->assertStatus(200)
         ->assertSee($alumno1->nombre)
         ->assertSee($alumno2->nombre);
});

test('se muestra formulario de creación de alumno', function () {
    $response = $this->get(route('alumnos.create'));
    $response->assertStatus(200);
});

test('se muestra formulario de edición de alumno', function () {
    $alumno = Alumno::factory()->create();
    
    $response = $this->get(route('alumnos.edit', $alumno));
    
    $response->assertStatus(200);
});

test('se muestra detalle de alumno', function () {
    $alumno = Alumno::factory()->create();
    $response = $this->get(route('alumnos.show', $alumno));
    $response->assertStatus(200);
});

test('se puede crear un alumno exitosamente', function () {
    $datos = [
        'codigo' => '2023000011',
        'nombre' => 'Juan Pérez',
        'correo' => 'juan@test.com',
        'fecha_nacimiento' => '2000-01-15',
        'sexo' => 'M',
        'carrera' => 'Ingeniería'
    ];
    
    $response = $this->post(route('alumnos.store'), $datos);
    $response->assertRedirect(route('alumnos.index'));
    $this->assertDatabaseHas('alumnos', ['codigo' => '2023000011']);
});

test('validación al crear alumno con datos inválidos', function () {
    $datos = [
        'correo' => 'correo-invalido',
        'sexo' => 'X'
    ];
    
    $response = $this->post(route('alumnos.store'), $datos);
    
    $response->assertSessionHasErrors();
});

test('se puede editar un alumno exitosamente', function () {
    $alumno = Alumno::factory()->create();
    
    $nuevosDatos = [
        'codigo' => '2023000022',
        'nombre' => 'Nombre Actualizado',
        'correo' => 'actualizado@test.com',
        'fecha_nacimiento' => '2001-02-20',
        'sexo' => 'F',
        'carrera' => 'Medicina'
    ];
    
    $response = $this->put(route('alumnos.update', $alumno), $nuevosDatos);
    $response->assertRedirect(route('alumnos.index'));
    $this->assertDatabaseHas('alumnos', ['codigo' => '2023000022']);
});

test('validación al editar alumno con datos inválidos', function () {
    $alumno = Alumno::factory()->create();
    
    $datosInvalidos = [
        'correo' => 'correo-invalido',
        'sexo' => 'X'
    ];
    
    $response = $this->put(route('alumnos.update', $alumno), $datosInvalidos);
    
    $response->assertSessionHasErrors();
});

test('se puede eliminar un alumno', function () {
    $alumno = Alumno::factory()->create();
    $response = $this->delete(route('alumnos.destroy', $alumno));
    $response->assertRedirect(route('alumnos.index'));
    $this->assertDatabaseMissing('alumnos', ['id' => $alumno->id]);
});

test('la lista de alumnos tiene paginación', function () {
    Alumno::factory()->count(35)->create();
    $response = $this->get('/alumnos');
    $response->assertStatus(200);
});

test('se puede crear alumno con campos opcionales vacíos', function () {
    $datos = [
        'codigo' => '2023000013',
        'nombre' => 'Alumno Sin Opcionales',
        'correo' => 'sin.opcionales@test.com',
        'fecha_nacimiento' => '2000-01-01',
        'sexo' => 'M',
        'carrera' => 'Derecho'
    ];
    
    $response = $this->post(route('alumnos.store'), $datos);
    $response->assertRedirect(route('alumnos.index'));
    
    $this->assertDatabaseHas('alumnos', [
        'codigo' => '2023000013',
        'nombre' => 'Alumno Sin Opcionales'
    ]);
});

test('navegación entre vistas funciona correctamente', function () {
    $alumno = Alumno::factory()->create();
    
    $response = $this->get(route('alumnos.index'));
    $response->assertStatus(200);
    
    $response = $this->get(route('alumnos.create'));
    $response->assertStatus(200);
    
    $response = $this->get(route('alumnos.show', $alumno));
    $response->assertStatus(200);
    
    $response = $this->get(route('alumnos.edit', $alumno));
    $response->assertStatus(200);
});