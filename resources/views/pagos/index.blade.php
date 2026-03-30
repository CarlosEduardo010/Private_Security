<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase italic">
            {{ __('Estado de Cuenta y Pagos') }}
        </h2>
    </x-slot>

    <div class="" x-data="{ filter: 'todos' }">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- 1. PANEL DE CONTROL PARA ADMIN (Fuera de la tabla) --}}
            @if(auth()->check() && auth()->user()->role && auth()->user()->role->nombre === 'Super_admin' )
                <div class="bg-indigo-900 rounded-3xl mb-8 flex justify-between items-center shadow-2xl border-l-8 border-indigo-500 overflow-hidden">
                <div class="p-6 flex items-center gap-4">
                    <div class="bg-indigo-800 p-3 rounded-2xl">
                        <i class="fas fa-shield-alt text-2xl text-white"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-white uppercase text-indigo-200 tracking-widest">Módulo Administrativo</p>
                        <h4 class="text-lg text-white font-bold">Validación de Ingresos</h4>
                    </div>
                </div>
                <div class="pr-6 m-6">
                    <a href="{{ route('admin.pagos.revision') }}" class="bg-white text-indigo-900 px-6 py-3 rounded-xl text-xs font-black uppercase shadow-sm hover:bg-indigo-50 transition-all inline-block">
                        <i class="fas fa-file-invoice-dollar mr-2"></i> Revisar Comprobantes
                    </a>
                </div>
            </div>
            @endif

            {{-- 2. RESUMEN RÁPIDO --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded-2xl shadow-sm border-l-8 border-red-500">
                    <p class="text-[10px] font-black text-gray-400 uppercase">Pendiente por Pagar</p>
                    <p class="text-2xl font-black text-red-600">
                        ${{ number_format($pagos->where('pagado', false)->sum('monto_pagado'), 2) }}
                    </p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border-l-8 border-green-500">
                    <p class="text-[10px] font-black text-gray-400 uppercase">Total Pagado</p>
                    <p class="text-2xl font-black text-green-600">
                        ${{ number_format($pagos->where('pagado', true)->sum('monto_pagado'), 2) }}
                    </p>
                </div>
            </div>

            {{-- 3. TABLA DE PAGOS --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100">
                <div class="p-6 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-700 uppercase text-sm">Historial de Cargos</h3>
                    <div class="flex gap-2">
                        <button @click="filter = 'todos'" :class="filter === 'todos' ? 'bg-indigo-600 text-white' : 'bg-gray-200'" class="px-3 py-1 rounded-full text-[10px] font-bold uppercase transition">Todos</button>
                        <button @click="filter = 'pendiente'" :class="filter === 'pendiente' ? 'bg-red-600 text-white' : 'bg-gray-200'" class="px-3 py-1 rounded-full text-[10px] font-bold uppercase transition">Pendientes</button>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Concepto / Área</th>
                            <th class="px-6 py-3 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Periodo</th>
                            <th class="px-6 py-3 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Monto</th>
                            <th class="px-6 py-3 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Estatus</th>
                            <th class="px-6 py-3 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($pagos as $pago)
                        <tr x-show="filter === 'todos' || (filter === 'pendiente' && !{{ $pago->pagado ? 'true' : 'false' }})">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-800">{{ $pago->asignacion->area->nombre ?? 'N/A' }}</div>
                                <div class="text-[10px] text-gray-400 font-bold uppercase">{{ $pago->asignacion->area->tipo ?? 'RENTA' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ Carbon\Carbon::create()->month($pago->mes_correspondiente)->translatedFormat('F') }} {{ $pago->anio_correspondiente }}
                            </td>
                            <td class="px-6 py-4 text-sm font-black text-gray-700">
                                ${{ number_format($pago->monto_pagado, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                @if($pago->pagado)
                                    <span class="px-3 py-1 text-[9px] font-black bg-green-100 text-green-700 rounded-full uppercase">Liquidado</span>
                                @elseif($pago->comprobante_path)
                                    <span class="px-3 py-1 text-[9px] font-black bg-orange-100 text-orange-700 rounded-full uppercase animate-pulse">Por Validar</span>
                                @else
                                    <span class="px-3 py-1 text-[9px] font-black bg-red-100 text-red-700 rounded-full uppercase">Pendiente</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if(!$pago->pagado)
                                    @if($pago->comprobante_path)
                                        <div class="flex items-center gap-2 justify-end">
                                            <span class="text-[9px] font-black text-orange-500 uppercase italic">En revisión</span>
                                            <i class="fas fa-clock text-orange-400 animate-pulse"></i>
                                        </div>
                                    @else
                                        <button @click="$dispatch('open-upload-modal', { id: {{ $pago->id }} })" 
                                                class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg text-[10px] font-black uppercase shadow-lg hover:bg-indigo-700 transition">
                                            Pagar Ahora
                                        </button>
                                    @endif
                                @else
                                    <span class="text-xs text-green-600 font-bold">Completado</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        
                    </tbody>
                </table>
                
                <div class="p-4 bg-gray-50">
                    {{ $pagos->links() }}
                </div>
            </div>
            
        </div>
    </div>

    {{-- 4. INCLUSIÓN DEL MODAL (Una sola vez, fuera del bucle) --}}
    @include('pagos.partials.modal-subir')

</x-app-layout>