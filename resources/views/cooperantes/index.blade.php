@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Cooperantes</h1>
        <a href="{{ route('cooperantes.create') }}" class="btn btn-primary">Nuevo Cooperante</a>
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
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cooperantes as $cooperante)
                        <tr>
                            <td>{{ $cooperante->id }}</td>
                            <td>{{ $cooperante->nombre }}</td>
                            <td>{{ $cooperante->email }}</td>
                            <td>{{ $cooperante->telefono ?? '-' }}</td>
                            <td>{{ $cooperante->direccion }}</td>
                            <td>
                                <span class="badge {{ $cooperante->activo ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $cooperante->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('cooperantes.show', $cooperante) }}" class="btn btn-sm btn-info">Ver</a>
                                <a href="{{ route('cooperantes.edit', $cooperante) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('cooperantes.destroy', $cooperante) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $cooperantes->links() }}
        </div>
    </div>
</div>
@endsection
