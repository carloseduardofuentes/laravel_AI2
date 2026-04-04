<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Asignación') }} #{{ $asignacion->id }}
            </h2>
            <a href="{{ route('asignaciones.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-ui.card class="p-8 text-gray-900">
                <form action="{{ route('asignaciones.update', $asignacion) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-6 border-b border-gray-100 pb-8">
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            
                            <div class="sm:col-span-3">
                                <label for="cooperante_id" class="block text-sm font-medium text-gray-700">Cooperante</label>
                                <div class="mt-1">
                                    <select id="cooperante_id" name="cooperante_id" required class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md @error('cooperante_id') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror">
                                        <option value="">Seleccione un cooperante</option>
                                        @foreach($cooperantes as $cooperante)
                                            <option value="{{ $cooperante->id }}" {{ old('cooperante_id', $asignacion->cooperante_id) == $cooperante->id ? 'selected' : '' }}>
                                                {{ $cooperante->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('cooperante_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="proyecto_id" class="block text-sm font-medium text-gray-700">Proyecto</label>
                                <div class="mt-1">
                                    <select id="proyecto_id" name="proyecto_id" required class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md @error('proyecto_id') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror">
                                        <option value="">Seleccione un proyecto</option>
                                        @foreach($proyectos as $proyecto)
                                            <option value="{{ $proyecto->id }}" {{ old('proyecto_id', $asignacion->proyecto_id) == $proyecto->id ? 'selected' : '' }}>
                                                {{ $proyecto->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('proyecto_id')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="fecha_asignacion" class="block text-sm font-medium text-gray-700">Fecha de Asignación</label>
                                <x-ui.icon-input 
                                    id="fecha_asignacion" 
                                    type="date"
                                    name="fecha_asignacion" 
                                    value="{{ old('fecha_asignacion', $asignacion->fecha_asignacion->format('Y-m-d')) }}" 
                                    required 
                                    :hasError="$errors->has('fecha_asignacion')" />
                                @error('fecha_asignacion')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label for="monto" class="block text-sm font-medium text-gray-700">Monto</label>
                                <x-ui.icon-input 
                                    id="monto" 
                                    type="number"
                                    name="monto" 
                                    step="0.01" 
                                    min="0"
                                    value="{{ old('monto', $asignacion->monto) }}" 
                                    required 
                                    :hasError="$errors->has('monto')">
                                    <x-slot name="icon">
                                        <span class="text-gray-500 sm:text-sm font-bold">$</span>
                                    </x-slot>
                                </x-ui.icon-input>
                                @error('monto')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-6">
                                <label for="notas" class="block text-sm font-medium text-gray-700">Notas</label>
                                <div class="mt-1">
                                    <textarea id="notas" name="notas" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md @error('notas') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror">{{ old('notas', $asignacion->notas) }}</textarea>
                                </div>
                                @error('notas')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <a href="{{ route('asignaciones.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3 transition duration-150 ease-in-out">
                            Cancelar
                        </a>
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Actualizar Asignación
                        </button>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
