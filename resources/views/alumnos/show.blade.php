@extends('layouts.layout')

@section('title', 'Detalle del Alumno')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Detalle del Alumno</h1>
        <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </a>
    </div>
    
    <div class="card border-0 shadow">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">
                <i class="fas fa-user-graduate me-2"></i>{{ $alumno->nombre }}
            </h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2 mb-3">Información Personal</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Código:</th>
                            <td><span class="badge bg-secondary">{{ $alumno->codigo }}</span></td>
                        </tr>
                        <tr>
                            <th>Nombre:</th>
                            <td class="fw-semibold">{{ $alumno->nombre }}</td>
                        </tr>
                        <tr>
                            <th>Correo:</th>
                            <td>
                                <a href="mailto:{{ $alumno->correo }}" class="text-decoration-none">
                                    <i class="fas fa-envelope me-1"></i>{{ $alumno->correo }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Fecha Nacimiento:</th>
                            <td>
                                @if($alumno->fecha_nacimiento)
                                    {{ \Carbon\Carbon::parse($alumno->fecha_nacimiento)->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">No especificada</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2 mb-3">Información Académica</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Sexo:</th>
                            <td>
                                @if($alumno->sexo == 'M')
                                    <span class="badge bg-info">Masculino</span>
                                @elseif($alumno->sexo == 'F')
                                    <span class="badge bg-pink">Femenino</span>
                                @else
                                    <span class="badge bg-secondary">No especificado</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Carrera:</th>
                            <td>{{ $alumno->carrera ?? 'No especificada' }}</td>
                        </tr>
                        <tr>
                            <th>Edad:</th>
                            <td>
                                @if($alumno->fecha_nacimiento)
                                    {{ \Carbon\Carbon::parse($alumno->fecha_nacimiento)->age }} años
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="card-footer bg-light border-top">
            <div class="d-flex justify-content-between">
                <a href="{{ route('alumnos.edit', $alumno) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Editar Alumno
                </a>
                <form action="{{ route('alumnos.destroy', $alumno) }}" method="POST" 
                      onsubmit="return confirm('¿Estás seguro de eliminar este alumno?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Eliminar Alumno
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection