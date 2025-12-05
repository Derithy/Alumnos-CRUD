@extends('layouts.layout')

@section('title', 'Lista de Alumnos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Lista de Alumnos</h1>
        <a href="{{ route('alumnos.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Nuevo Alumno
        </a>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="15%">Código</th>
                            <th width="25%">Nombre</th>
                            <th width="25%">Correo</th>
                            <th width="20%">Carrera</th>
                            <th width="10%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alumnos as $alumno)
                            <tr>
                                <td class="fw-semibold">{{ $alumno->id }}</td>
                                <td><span class="badge bg-secondary">{{ $alumno->codigo }}</span></td>
                                <td>{{ $alumno->nombre }}</td>
                                <td>
                                    <a href="mailto:{{ $alumno->correo }}" class="text-decoration-none">
                                        {{ $alumno->correo }}
                                    </a>
                                </td>
                                <td>{{ $alumno->carrera }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('alumnos.show', $alumno) }}" 
                                           class="btn btn-sm btn-outline-info" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('alumnos.edit', $alumno) }}" 
                                           class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('alumnos.destroy', $alumno) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Eliminar"
                                                    onclick="return confirm('¿Eliminar este alumno?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-users-slash fa-3x mb-3 text-muted"></i>
                                    <p class="text-muted fs-5">No hay alumnos registrados</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($alumnos->hasPages())
                <div class="card-footer border-top-0">
                    <div class="d-flex justify-content-center">
                        {{ $alumnos->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection