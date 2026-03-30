<template x-teleport="body">
    <div x-show="openModalPeaton" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900 opacity-75" @click="openModalPeaton = false; resetPeaton()"></div>
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg z-10 overflow-hidden border-t-8 border-indigo-600">
                <form action="{{ route('visitas.store') }}" method="POST" class="p-8"
                    @submit="if(estaBloqueado) { $event.preventDefault(); alert('Acceso Prohibido'); }">
                    @csrf

                    <h3 class="text-xl font-black text-gray-800 mb-6 uppercase italic">Registrar Entrada Peatonal</h3>

                    @if (!$isRecepcion && $peatonErrors->any())
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show" x-transition
                            class="bg-red-600 border-l-4 border-red-800 p-4 mb-4 rounded-lg">
                            <p class="text-white font-black uppercase text-xs mb-2">Error al registrar</p>
                            @foreach ($peatonErrors->all() as $error)
                                <p class="text-red-100 text-[11px] font-bold">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <template x-if="estaBloqueado">
                        <div class="bg-red-600 border-l-4 border-red-800 p-4 mb-4 animate-pulse rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-user-shield text-white mr-3 text-2xl"></i>
                                <div>
                                    <p class="text-white font-black uppercase text-xs">Sujeto en Lista Negra</p>
                                    <p class="text-red-100 text-[10px] font-bold" x-text="'MOTIVO: ' + motivoBloqueo"></p>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Identificacion / DNI</label>
                            <input type="text" name="identificacion_folio" x-model="form.identificacion_folio" @blur="buscarPersona()" class="w-full rounded-xl border-gray-200 font-bold focus:ring-indigo-500" required>
                            <span x-show="buscando" class="text-[9px] text-indigo-500 animate-pulse font-black italic">Buscando...</span>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Tipo de Identificacion</label>
                            <select name="tipo_identificacion_id" x-model="form.tipo_identificacion_id" :disabled="existeEnDB" :class="existeEnDB ? 'bg-gray-100 cursor-not-allowed' : ''" class="w-full rounded-xl border-gray-200 font-bold" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($identificaciones as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                @endforeach
                            </select>
                            <template x-if="existeEnDB">
                                <input type="hidden" name="tipo_identificacion_id" :value="form.tipo_identificacion_id">
                            </template>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="nombre" x-model="form.nombre" :readonly="existeEnDB" :class="existeEnDB ? 'bg-gray-100' : ''" placeholder="Nombre" class="rounded-xl border-gray-200 italic w-full" required>
                            <input type="text" name="apellidos" x-model="form.apellidos" :readonly="existeEnDB" :class="existeEnDB ? 'bg-gray-100' : ''" placeholder="Apellidos" class="rounded-xl border-gray-200 italic w-full" required>
                        </div>

                        <select name="empresa_id" x-model="form.empresa_id" class="w-full rounded-xl border-gray-200 italic">
                            <option value="">-- Seleccionar Empresa --</option>
                            @foreach($empresas as $e) <option value="{{ $e->id }}">{{ $e->nombre }}</option> @endforeach
                        </select>

                        <div class="grid grid-cols-2 gap-4">
                            <select name="motivo_id" class="rounded-xl border-gray-200 italic" required>
                                <option value="">-- Motivo de Entrada --</option>
                                @foreach($motivos as $m) <option value="{{ $m->id }}">{{ $m->nombre }}</option> @endforeach
                            </select>
                            <select name="area_destino_id" class="rounded-xl border-gray-200 italic" required>
                                <option value="">-- Area de Destino --</option>
                                @foreach($areas as $a) <option value="{{ $a->id }}">{{ $a->nombre }}</option> @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Punto de Acceso</label>
                            <select name="punto_acceso_id" x-model="form.punto_acceso_id" class="w-full rounded-xl border-gray-200 italic" required>
                                <option value="">-- Seleccionar Punto --</option>
                                @foreach($puntosAcceso as $p)
                                    <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t pt-6 border-gray-50">
                        <button type="button" @click="resetPeaton()"
                            class="group flex items-center gap-2 text-[10px] font-black text-red-500 hover:text-gray-400 uppercase tracking-widest transition-colors">
                            <i class="fas fa-eraser group-hover:animate-bounce"></i>
                            <span>Vaciar Formulario</span>
                        </button>
                        <button type="button" @click="openModalPeaton = false; estaBloqueado = false; resetPeaton()"
                            class="text-xs font-black text-gray-400 uppercase tracking-widest">Cerrar</button>

                        <button type="submit"
                            :disabled="estaBloqueado"
                            :class="estaBloqueado ? 'bg-gray-400 cursor-not-allowed opacity-50' : 'bg-indigo-600 hover:bg-indigo-700'"
                            class="bg-indigo-600 text-white px-8 py-2 rounded-xl font-black text-xs shadow-md transition uppercase">
                            <span x-show="!estaBloqueado">Registrar Entrada</span>
                            <span x-show="estaBloqueado">Acceso Prohibido</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
