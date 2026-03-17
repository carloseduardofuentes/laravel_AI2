@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Cooperante: {{ $cooperante->nombre }}</h1>
        <a href="{{ route('cooperantes.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">ID:</dt>
                <dd class="col-sm-9">{{ $cooperante->id }}</dd>

                <dt class="col-sm-3">Nombre:</dt>
                <dd class="col-sm-9">{{ $cooperante->nombre }}</dd>

                <dt class="col-sm-3">Email:</dt>
                <dd class="col-sm-9">{{ $cooperante->email }}</dd>

                <dt class="col-sm-3">Teléfono:</dt>
                <dd class="col-sm-9">{{ $cooperante->telefono ?? '-' }}</dd>

                <dt class="col-sm-3">Dirección:</dt>
                <dd class="col-sm-9">{{ $cooperante->direccion }}</dd>

                <dt class="col-sm-3">Estado:</dt>
                <dd class="col-sm-9">
                    <span class="badge {{ $cooperante->activo ? 'bg-success' : 'bg-secondary' }}">
                        {{ $cooperante->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </dd>

                <dt class="col-sm-3">Fecha de creación:</dt>
                <dd class="col-sm-9">{{ $cooperante->created_at->format('d/m/Y H:i') }}</dd>
            </dl>

            <div class="mt-3">
                <a href="{{ route('cooperantes.edit', $cooperante) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('cooperantes.destroy', $cooperante) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Está seguro?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
