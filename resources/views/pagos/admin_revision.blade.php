<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight uppercase italic">
            {{ __('Validación de Comprobantes Pendientes') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ imgModal: false, imgUrl: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($pagos->isEmpty())
                <div class="bg-white p-12 rounded-3xl shadow-sm text-center border-2 border-dashed border-slate-200">
                    <i class="fas fa-check-circle text-5xl text-green-400 mb-4"></i>
                    <p class="text-slate-500 font-bold uppercase tracking-widest text-sm">No hay pagos pendientes de revisión</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($pagos as $pago)
                        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100 flex flex-col">
                            {{-- Vista previa del comprobante --}}
                            <div class="h-48 bg-slate-100 relative group cursor-pointer" @click="imgModal = true; imgUrl = '{{ asset('storage/' . $pago->comprobante_path) }}'">
                                @if(Str::endsWith($pago->comprobante_path, '.pdf'))
                                    <div class="flex flex-col items-center justify-center h-full text-red-500">
                                        <i class="fas fa-file-pdf text-5xl"></i>
                                        <span class="text-[10px] font-black uppercase mt-2">Documento PDF</span>
                                    </div>
                                @else
                                <div class="flex flex-col items-center justify-center h-full text-blue-500">
                                        <i class="fas fa-file-image text-5xl"></i>
                                        <span class="text-[10px] font-black uppercase mt-2">Imagen</span>
                                    </div>
                                @endif
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition bg-black/20">
                                    <span class="bg-white text-slate-800 px-3 py-1 rounded-full text-[10px] font-black uppercase shadow-lg">Ampliar</span>
                                </div>
                            </div>

                            {{-- Detalles del Pago --}}
                            <div class="p-6 space-y-4 flex-1">
                                <div>
                                    <p class="text-[10px] font-black text-indigo-500 uppercase tracking-widest">Inquilino</p>
                                    <h4 class="font-bold text-slate-800">{{ $pago->asignacion->inquilino->name }}</h4>
                                    <p class="text-xs text-slate-400 font-bold uppercase">{{ $pago->asignacion->area->nombre }}</p>
                                </div>

                                <div class="flex justify-between items-end border-t border-slate-50 pt-4">
                                    <div>
                                        <p class="text-[10px] font-black text-slate-400 uppercase">Monto a Validar</p>
                                        <p class="text-xl font-black text-slate-700">${{ number_format($pago->monto_pagado, 2) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] font-black text-slate-400 uppercase">Periodo</p>
                                        <p class="text-xs font-bold text-slate-600">{{ $pago->mes_correspondiente }}/{{ $pago->anio_correspondiente }}</p>
                                    </div>
                                </div>

                                {{-- Botón de Acción --}}
                                <form action="{{ route('admin.pagos.validar', $pago->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-green-100 hover:bg-green-600 transition active:scale-95">
                                        Aprobar Pago
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Modal para ver imagen completa --}}
        <div x-show="imgModal" 
            x-cloak 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @keydown.escape.window="imgModal = false"
            class="fixed inset-0 z-[9999] flex items-center justify-center">
            
            {{-- Fondo: Espacio libre para cerrar --}}
            <div @click="imgModal = false" 
                class="absolute inset-0 bg-black/80 cursor-pointer">
            </div>
            
            {{-- Botón de cierre superior --}}
            <button @click="imgModal = false" 
                    class="absolute top-6 right-6 text-white hover:text-red-500 text-4xl z-[10001] transition-all">
                <i class="fas fa-times-circle"></i>
            </button>

            {{-- Contenedor principal con medidas fijas --}}
            <div class="relative z-[10000] bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col" 
                style="width: 50vw; height: 75vh;"
                @click.stop>
                
                {{-- Área de Visualización (Crece para ocupar el espacio) --}}
                <div class="flex-1 flex items-center justify-center overflow-hidden bg-gray-50">
                    {{-- Caso PDF --}}
                    <template x-if="imgUrl && imgUrl.toLowerCase().endsWith('.pdf')">
                        <iframe :src="imgUrl" class="w-full h-full border-none"></iframe>
                    </template>

                    {{-- Caso Imagen --}}
                    <template x-if="imgUrl && !imgUrl.toLowerCase().endsWith('.pdf')">
                        <img :src="imgUrl" class="max-w-full max-h-full object-contain p-6">
                    </template>
                </div>

                {{-- BARRA DE ACCIONES (Fuera de los templates para que siempre sea visible) --}}
                <div class="p-4 bg-white border-t border-gray-100 flex justify-center items-center gap-4">
                    <a :href="imgUrl" 
                    download 
                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition shadow-lg shadow-indigo-100">
                        <i class="fas fa-download"></i>
                        Descargar
                    </a>
                    
                    <button @click="imgModal = false" 
                            class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition">
                        Cerrar Vista
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>