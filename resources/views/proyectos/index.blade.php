@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Proyectos</h1>
        <a href="{{ route('proyectos.create') }}" class="btn btn-primary">Nuevo Proyecto</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proyectos as $proyecto)
                        <tr>
                            <td>{{ $proyecto->id }}</td>
                            <td>{{ $proyecto->nombre }}</td>
                            <td>{{ $proyecto->descripcion ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $proyecto->activo ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $proyecto->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-info">Ver</a>
                                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $proyectos->links() }}
        </div>
    </div>
</div>
@endsection
