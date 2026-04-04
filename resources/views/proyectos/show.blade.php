<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalles del Proyecto') }}
            </h2>
            <a href="{{ route('proyectos.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <x-ui.card>
                
                <div class="px-6 py-8 sm:px-8 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-white flex flex-col sm:flex-row justify-between items-start sm:items-center">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center text-white text-3xl font-bold shadow-md transform rotate-3">
                            {{ substr($proyecto->nombre, 0, 1) }}
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl leading-7 font-bold text-gray-900">{{ $proyecto->nombre }}</h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500 font-mono">
                                ID: PRJ-{{ str_pad($proyecto->id, 4, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 sm:mt-0 flex flex-col items-end">
                        @if($proyecto->activo)
                            <x-ui.badge color="emerald" class="shadow-sm">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Proyecto Activo
                            </x-ui.badge>
                        @else
                            <x-ui.badge color="gray" class="shadow-sm">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Proyecto Inactivo
                            </x-ui.badge>
                        @endif
                        <span class="text-xs text-gray-400 mt-2">Registrado: {{ $proyecto->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
                
                <div class="border-t border-gray-100 px-6 py-6 sm:px-8 bg-white">
                    <h4 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Descripción General</h4>
                    <div class="prose max-w-none text-gray-600">
                        @if($proyecto->descripcion)
                            <p class="whitespace-pre-wrap leading-relaxed">{{ $proyecto->descripcion }}</p>
                        @else
                            <p class="italic text-gray-400">Este proyecto no cuenta con una descripción detallada asociada en el sistema.</p>
                        @endif
                    </div>
                </div>
                
                <div class="bg-gray-50 px-6 py-5 sm:px-8 border-t border-gray-200 flex justify-end space-x-3 items-center">
                    <a href="{{ route('asignaciones.reporte', ['proyecto_id' => $proyecto->id]) }}" class="inline-flex items-center px-4 py-2 bg-emerald-50 border border-emerald-200 rounded-lg font-semibold text-xs text-emerald-700 uppercase tracking-widest hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm mr-auto">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Ver Reporte
                    </a>
                    
                    <a href="{{ route('proyectos.edit', $proyecto) }}" class="inline-flex items-center px-5 py-2.5 bg-amber-500 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Modificar
                    </a>
                    
                    <form action="{{ route('proyectos.destroy', $proyecto) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-red-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm" onclick="return confirm('ATENCIÓN: ¿Está 100% seguro de querer eliminar este proyecto? Esta acción es irreversible.')">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Borrar
                        </button>
                    </form>
                </div>
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
