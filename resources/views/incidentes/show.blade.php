<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle de Incidente: ') }} {{ $incidente->folio }}
            </h2>
            <a href="{{ route('incidentes.index') }}" class="text-sm text-indigo-600 hover:underline font-bold">
                <i class="fas fa-arrow-left"></i> Volver a la lista
            </a>
        </div>
    </x-slot>

    <div class="">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white p-6 rounded-lg shadow border">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 text-center md:text-left">
                    <div>
                        <p class="text-sm font-bold text-gray-500 uppercase">Estatus [cite: 363]</p>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 uppercase shadow-sm">
                            {{ $incidente->status }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-500 uppercase">Prioridad [cite: 361]</p>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $incidente->prioridad === 'ALTA' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700' }} shadow-sm">
                            {{ $incidente->prioridad }}
                        </span>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <h3 class="font-bold text-gray-700 flex items-center">
                        <i class="fas fa-file-alt mr-2"></i> Descripción de los hechos [cite: 362]
                    </h3>
                    <p class="text-gray-600 mt-2 italic border-l-4 border-red-500 pl-4 bg-gray-50 p-3 rounded">
                        {{ $incidente->descripcion }}
                    </p>
                </div>

                @if($incidente->evidencias->isNotEmpty())
                    <div class="mt-8 border-t pt-6">
                        <h4 class="font-bold text-gray-700 mb-4 flex items-center">
                            <i class="fas fa-camera mr-2"></i> Evidencias Fotográficas [cite: 601]
                        </h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($incidente->evidencias as $foto)
                                <a href="{{ asset('storage/' . $foto->archivo_url) }}" target="_blank" class="hover:opacity-75 transition">
                                    <img src="{{ asset('storage/' . $foto->archivo_url) }}" class="rounded shadow border h-40 w-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="bg-white p-6 rounded-lg border shadow-sm">
                <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2">Línea de Seguimiento Operativo</h3>
                <div class="space-y-4">
                    @forelse($incidente->seguimientos as $nota)
                        <div class="bg-gray-50 p-4 rounded-lg shadow-sm border-l-4 border-indigo-500 transition hover:bg-gray-100">
                            <p class="text-sm text-gray-800 leading-relaxed">{{ $nota->nota }}</p>
                            <p class="text-xs text-indigo-600 mt-3 font-bold flex items-center">
                                <i class="fas fa-user-circle mr-1"></i> {{ $nota->usuario->name }} 
                                <span class="text-gray-400 mx-2">|</span> 
                                <i class="fas fa-clock mr-1"></i> {{ $nota->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    @empty
                        <div class="text-center py-6">
                            <i class="fas fa-info-circle text-gray-300 text-3xl mb-2"></i>
                            <p class="text-gray-500 italic">Sin notas de seguimiento registradas aún.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            @if($incidente->status !== 'CERRADO')
                <div class="bg-white p-6 rounded-lg shadow-lg border-2 border-indigo-50 transition hover:border-indigo-100">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center text-lg">
                        <i class="fas fa-comment-dots mr-2 text-indigo-500"></i> Registrar Seguimiento y Conclusión 
                    </h3>
                    
                    <form action="{{ route('incidentes.seguimiento', $incidente->id) }}" method="POST">
                        @csrf
                        <textarea 
                            name="nota" 
                            rows="4" 
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm p-4" 
                            placeholder="Escriba los avances, acciones tomadas o conclusión final del evento..." 
                            required
                        ></textarea>
                        
                        <div class="mt-4 flex flex-col sm:flex-row justify-end gap-3">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition shadow-md">
                                <i class="fas fa-save mr-2"></i> Guardar Nota de Seguimiento
                            </button>
                            
                            @if($incidente->seguimientos->isNotEmpty())
                                <button type="button" 
                                        onclick="if(confirm('¿Desea finalizar y cerrar este incidente formalmente? Esta acción no se puede deshacer.')) document.getElementById('form-cerrar').submit();" 
                                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition shadow-md">
                                    <i class="fas fa-lock mr-2"></i> Finalizar y Cerrar Caso [cite: 643]
                                </button>
                            @endif
                        </div>
                    </form>

                    <form id="form-cerrar" action="{{ route('incidentes.cerrar', $incidente->id) }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            @else
                <div class="bg-green-50 border-l-8 border-green-500 p-6 rounded-lg shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-double text-green-500 text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-bold text-green-800">Incidente Cerrado Formalmente </h3>
                            <p class="text-sm text-green-700">
                                Este folio ya ha sido concluido. Según la **RN-21**, no admite más modificaciones o seguimientos operativos. 
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>