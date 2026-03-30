<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight flex items-center">
            <i class="fas fa-shield-alt mr-2"></i> {{ __('Centro de Control de Alertas Críticas') }}
        </h2>
    </x-slot>

    <div class="">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg border-t-4 border-red-600">
                <div class="p-6">
                    <h3 class="text-lg font-black text-red-700 uppercase mb-4 flex items-center">
                        <i class="fas fa-user-lock mr-2"></i> Intentos de Entrada: Lista Negra
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($bloqueosDetectados as $bloqueo)
                            <div class="bg-red-50 p-4 rounded-lg border border-red-200 flex justify-between items-center">
                                <div>
                                    <p class="text-sm font-bold text-red-800">Folio: {{ $bloqueo->folio }}</p>
                                    <p class="text-xs text-gray-600 italic">{{ $bloqueo->descripcion }}</p>
<p class="text-[10px] mt-2 font-bold uppercase text-gray-500">
    Detectado por: {{ $bloqueo->reportado_por?->name ?? 'Sistema / Desconocido' }}
</p>                               
 </div>
                                <a href="{{ route('incidentes.show', $bloqueo->id) }}" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-red-700">Ver Folio</a>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 italic">No se han detectado intrusiones de lista negra hoy.</p>
                        @endforelse
                    </div>
                    <div class="mt-4">
                        {{ $bloqueosDetectados->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
