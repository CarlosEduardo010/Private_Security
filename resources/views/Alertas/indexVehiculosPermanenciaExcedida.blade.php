<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight flex items-center">
            <i class="fas fa-shield-alt mr-2"></i> {{ __('Centro de Control de Alertas Críticas') }}
        </h2>
    </x-slot>

    <div class="">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg border-t-4 border-green-600">
                <div class="p-6">
                    <h3 class="text-lg font-black text-green-600 uppercase mb-4 flex items-center">
                        <i class="fas fa-car mr-2"></i> Accesos Vehiculares con Permanencia Excedida (>12h)
                    </h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-[10px] font-bold text-gray-500 uppercase italic">
                                    <th class="px-4 py-2">Vehículo</th>
                                    <th class="px-4 py-2">Conductor / Área</th>
                                    <th class="px-4 py-2">Ingreso</th>
                                    <th class="px-4 py-2">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($vehiculosVencidos as $v)
                                    <tr class="hover:bg-green-50">
                                        <td class="px-2 py-2">
                                            <div class="text-sm font-bold">{{ $v->vehiculo->marca ?? 'Vehículo' }} {{ $v->vehiculo->modelo ?? '' }}</div>
                                            <div class="text-[10px] text-gray-400 font-mono">{{ $v->vehiculo->placa ?? 'N/A' }}</div>
                                            <div class="text-[10px] text-gray-400 font-mono">{{ $v->folio }}</div>
                                        </td>
                                        <td class="px-2 py-2">
                                            <div class="text-xs font-bold">{{ $v->conductor->nombre ?? 'N/A' }} {{ $v->conductor->apellidos ?? '' }}</div>
                                            <div class="text-xs text-gray-500">{{ $v->areaDestino->nombre ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-2 py-2 text-red-600 font-bold text-xs">
                                            {{ $v->fecha_hora_entrada->format('d/m H:i') }}
                                            <span class="block text-[9px] text-gray-400 font-normal">Hace {{ $v->fecha_hora_entrada->diffInHours() }} horas</span>
                                        </td>
                                        <td class="px-2 py-2">
                                            <form action="{{ route('vehiculos.salida', $v->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-gray-800 text-white px-3 py-1 rounded text-[10px] font-bold hover:bg-black transition">
                                                    FORZAR SALIDA
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-2 text-center text-gray-500">No hay accesos vehiculares vencidos.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $vehiculosVencidos->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
