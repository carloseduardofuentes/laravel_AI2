@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Proyecto: {{ $proyecto->nombre }}</h1>
        <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">ID:</dt>
                <dd class="col-sm-9">{{ $proyecto->id }}</dd>

                <dt class="col-sm-3">Nombre:</dt>
                <dd class="col-sm-9">{{ $proyecto->nombre }}</dd>

                <dt class="col-sm-3">Descripción:</dt>
                <dd class="col-sm-9">{{ $proyecto->descripcion ?? '-' }}</dd>

                <dt class="col-sm-3">Estado:</dt>
                <dd class="col-sm-9">
                    <span class="badge {{ $proyecto->activo ? 'bg-success' : 'bg-secondary' }}">
                        {{ $proyecto->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </dd>

                <dt class="col-sm-3">Fecha de creación:</dt>
                <dd class="col-sm-9">{{ $proyecto->created_at->format('d/m/Y H:i') }}</dd>
            </dl>

            <div class="mt-3">
                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
