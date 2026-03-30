<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight flex items-center">
            <i class="fas fa-shield-alt mr-2"></i> {{ __('Centro de Control de Alertas Críticas') }}
        </h2>
    </x-slot>

    <div class="">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            

            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg border-t-4 border-orange-500">
                <div class="p-6">
                    <h3 class="text-lg font-black text-orange-600 uppercase mb-4 flex items-center">
                        <i class="fas fa-hourglass-end mr-2"></i> Visitas con Permanencia Excedida (>12h)
                    </h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-[10px] font-bold text-gray-500 uppercase italic">
                                    <th class="px-4 py-2">Visitante</th>
                                    <th class="px-4 py-2">Empresa / Área</th>
                                    <th class="px-4 py-2">Ingreso</th>
                                    <th class="px-4 py-2">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($visitasVencidas as $v)
                                    <tr class="hover:bg-orange-50">
                                        <td class="px-4 py-3">
                                            <div class="text-sm font-bold">{{ $v->persona->nombre }} {{ $v->persona->apellidos }}</div>
                                            <div class="text-[10px] text-gray-400 font-mono">{{ $v->folio }}</div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="text-xs font-bold">{{ $v->persona->empresa->nombre ?? 'N/A' }}</div>
                                            <div class="text-xs text-gray-500">{{ $v->areaDestino->nombre }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-red-600 font-bold text-xs">
                                            {{ $v->fecha_hora_entrada->format('d/m H:i') }}
                                            <span class="block text-[9px] text-gray-400 font-normal">Hace {{ $v->fecha_hora_entrada->diffInHours() }} horas</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <form action="{{ route('visitas.salida', $v->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-gray-800 text-white px-3 py-1 rounded text-[10px] font-bold hover:bg-black transition">
                                                    FORZAR SALIDA
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $visitasVencidas->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
