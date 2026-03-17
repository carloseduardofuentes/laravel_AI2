@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Asignación</h1>
        <a href="{{ route('asignaciones.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('asignaciones.update', $asignacion) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="cooperante_id" class="form-label">Cooperante</label>
                    <select class="form-select @error('cooperante_id') is-invalid @enderror" id="cooperante_id" name="cooperante_id" required>
                        <option value="">Seleccione un cooperante</option>
                        @foreach($cooperantes as $cooperante)
                            <option value="{{ $cooperante->id }}" {{ old('cooperante_id', $asignacion->cooperante_id) == $cooperante->id ? 'selected' : '' }}>
                                {{ $cooperante->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('cooperante_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="proyecto_id" class="form-label">Proyecto</label>
                    <select class="form-select @error('proyecto_id') is-invalid @enderror" id="proyecto_id" name="proyecto_id" required>
                        <option value="">Seleccione un proyecto</option>
                        @foreach($proyectos as $proyecto)
                            <option value="{{ $proyecto->id }}" {{ old('proyecto_id', $asignacion->proyecto_id) == $proyecto->id ? 'selected' : '' }}>
                                {{ $proyecto->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('proyecto_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="fecha_asignacion" class="form-label">Fecha de Asignación</label>
                    <input type="date" class="form-control @error('fecha_asignacion') is-invalid @enderror" id="fecha_asignacion" name="fecha_asignacion" value="{{ old('fecha_asignacion', $asignacion->fecha_asignacion->format('Y-m-d')) }}" required>
                    @error('fecha_asignacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="monto" class="form-label">Monto</label>
                    <input type="number" class="form-control @error('monto') is-invalid @enderror" id="monto" name="monto" value="{{ old('monto', $asignacion->monto) }}" step="0.01" min="0" required>
                    @error('monto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea class="form-control @error('notas') is-invalid @enderror" id="notas" name="notas" rows="3">{{ old('notas', $asignacion->notas) }}</textarea>
                    @error('notas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('asignaciones.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
