<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Proyecto') }}
            </h2>
            <a href="{{ route('proyectos.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-ui.card>
                
                <div class="bg-amber-50/50 border-b border-gray-100 px-8 py-6">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Editando: {{ $proyecto->nombre }}
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">Realiza las modificaciones necesarias para este proyecto de la plataforma.</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('proyectos.update', $proyecto) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-6">
                            
                            <div>
                                <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-1">Nombre del Proyecto <span class="text-red-500">*</span></label>
                                <x-ui.icon-input 
                                    id="nombre" 
                                    name="nombre" 
                                    value="{{ old('nombre', $proyecto->nombre) }}" 
                                    required 
                                    :hasError="$errors->has('nombre')">
                                    <x-slot name="icon">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </x-slot>
                                </x-ui.icon-input>
                                @error('nombre')
                                    <p class="mt-2 text-sm text-red-600 flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="descripcion" class="block text-sm font-semibold text-gray-700 mb-1">Descripción <span class="text-gray-400 font-normal">(Opcional)</span></label>
                                <textarea id="descripcion" name="descripcion" rows="4" class="focus:ring-emerald-500 focus:border-emerald-500 block w-full sm:text-sm border-gray-300 rounded-lg shadow-sm transition-all duration-200 hover:border-gray-400 resize-none @error('descripcion') border-red-300 text-red-900 focus:ring-red-500 focus:border-red-500 @enderror">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                                @error('descripcion')
                                    <p class="mt-2 text-sm text-red-600 flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-gray-50 border border-gray-100 rounded-lg p-4">
                                <div class="relative flex items-start">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" id="activo" name="activo" value="1" {{ old('activo', $proyecto->activo) ? 'checked' : '' }} class="focus:ring-emerald-500 h-5 w-5 text-emerald-600 border-gray-300 rounded transition-colors cursor-pointer">
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="activo" class="font-bold text-gray-800 cursor-pointer select-none">Proyecto Activo</label>
                                        <p class="text-gray-500 mt-1">Marque o desmarque esta opción si necesita activar o desactivar temporalmente el proyecto.</p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end items-center gap-3">
                            <a href="{{ route('proyectos.index') }}" class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-200">
                                Cancelar
                            </a>
                            <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-emerald-600 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-200">
                                <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Actualizar Proyecto
                            </button>
                        </div>
                    </form>
                </div>
                </x-ui.card>
        </div>
    </div>
</x-app-layout>
