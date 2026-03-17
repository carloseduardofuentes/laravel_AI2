@extends('layouts.app传统')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Reporte de Asignaciones por Cooperante</h1>
        <a href="{{ route('asignaciones.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('asignaciones.reporte.buscar') }}" method="GET" class="row g-3">
                <div class="col-md-8">
                    <label for="cooperante_id" class="form-label">Seleccionar Cooperante</label>
                    <select class="form-select" id="cooperante_id" name="cooperante_id" required>
                        <option value="">Seleccione un cooperante</option>
                        @foreach($cooperantes as $cooperante)
                            <option value="{{ $cooperante->id }}" {{ request('cooperante_id') == $cooperante->id ? 'selected' : '' }}>
                                {{ $cooperante->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Buscar</button>
                </div>
            </form>
        </div>
    </div>

    @if($cooperante)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Cooperante: {{ $cooperante->nombre }}</h5>
                <small class="text-muted">{{ $cooperante->email }}</small>
            </div>
            <div class="card-body">
                @if($asignaciones->count() > 0)
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">N.</th>
                                <th>Proyecto</th>
                                <th>Fecha Asignación</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($asignaciones as $index => $asignacion)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $asignacion->proyecto->nombre }}</td>
                                    <td>{{ $asignacion->fecha_asignacion->format('d/m/Y') }}</td>
                                    <td class="text-end">${{ number_format($asignacion->monto, 2) }}</td>
                                </tr>
                            @endforeach
                            <tr class="table-secondary fw-bold">
                                <td colspan="3" class="text-end">Total</td>
                                <td class="text-end">${{ number_format($total, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No hay asignaciones para este cooperante.</p>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
