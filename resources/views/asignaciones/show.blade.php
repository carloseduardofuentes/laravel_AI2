@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Asignación #{{ $asignacion->id }}</h1>
        <a href="{{ route('asignaciones.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">Cooperante:</dt>
                <dd class="col-sm-9">{{ $asignacion->cooperante->nombre }}</dd>

                <dt class="col-sm-3">Proyecto:</dt>
                <dd class="col-sm-9">{{ $asignacion->proyecto->nombre }}</dd>

                <dt class="col-sm-3">Fecha de Asignación:</dt>
                <dd class="col-sm-9">{{ $asignacion->fecha_asignacion->format('d/m/Y') }}</dd>

                <dt class="col-sm-3">Monto:</dt>
                <dd class="col-sm-9">${{ number_format($asignacion->monto, 2) }}</dd>

                <dt class="col-sm-3">Notas:</dt>
                <dd class="col-sm-9">{{ $asignacion->notas ?? '-' }}</dd>

                <dt class="col-sm-3">Fecha de creación:</dt>
                <dd class="col-sm-9">{{ $asignacion->created_at->format('d/m/Y H:i') }}</dd>
            </dl>

            <div class="mt-3">
                <a href="{{ route('asignaciones.edit', $asignacion) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('asignaciones.destroy', $asignacion) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
