@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Asignaciones</h1>
        <div>
            <a href="{{ route('asignaciones.create') }}" class="btn btn-primary">Nueva Asignación</a>
            <a href="{{ route('asignaciones.reporte') }}" class="btn btn-info">Reporte</a>
        </div>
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
                        <th>Cooperante</th>
                        <th>Proyecto</th>
                        <th>Fecha Asignación</th>
                        <th>Monto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($asignaciones as $asignacion)
                        <tr>
                            <td>{{ $asignacion->id }}</td>
                            <td>{{ $asignacion->cooperante->nombre }}</td>
                            <td>{{ $asignacion->proyecto->nombre }}</td>
                            <td>{{ $asignacion->fecha_asignacion->format('d/m/Y') }}</td>
                            <td>${{ number_format($asignacion->monto, 2) }}</td>
                            <td>
                                <a href="{{ route('asignaciones.show', $asignacion) }}" class="btn btn-sm btn-info">Ver</a>
                                <a href="{{ route('asignaciones.edit', $asignacion) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('asignaciones.destroy', $asignacion) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $asignaciones->links() }}
        </div>
    </div>
</div>
@endsection
