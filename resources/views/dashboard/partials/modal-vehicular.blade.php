<template x-teleport="body">
    <div x-show="openModalVehiculo" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900 opacity-75" @click="openModalVehiculo = false; resetVehiculo()"></div>

            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg z-10 overflow-hidden border-t-8 border-green-600">
                <form @submit.prevent="submitFormVehiculo" class="p-8">
                    @csrf

                    <h3 class="text-xl font-black text-gray-800 mb-6 uppercase italic">Registrar Entrada Vehicular</h3>

                    @if (!$isRecepcion && $vehiculoErrors->any())
                        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4500)" x-show="show" x-transition
                            class="bg-red-600 border-l-4 border-red-800 p-4 mb-4 rounded-lg">
                            <p class="text-white font-black uppercase text-xs mb-2">Error al registrar</p>
                            @foreach ($vehiculoErrors->all() as $error)
                                <p class="text-red-100 text-[11px] font-bold">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <template x-if="estaBloqueadoVehiculo">
                        <div class="bg-red-600 border-l-4 border-red-800 p-4 mb-4 animate-pulse rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-shield-alt text-white mr-3 text-2xl"></i>
                                <div>
                                    <p class="text-white font-black uppercase text-xs">Vehiculo / Conductor Bloqueado</p>
                                    <p class="text-red-100 text-[10px] font-bold" x-text="'MOTIVO: ' + motivoBloqueoVehiculo"></p>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-1">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Placas</label>
                                <input type="text" x-model="formVehiculo.placa" @blur="buscarVehiculo()"
                                       class="w-full rounded-xl border-gray-200 font-bold focus:ring-green-500 uppercase" required>
                            </div>
                            <div class="col-span-1">
                                <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Color</label>
                                <input type="text" x-model="formVehiculo.color" placeholder="Ej. Blanco"
                                       class="w-full rounded-xl border-gray-200 font-bold uppercase focus:ring-green-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" x-model="formVehiculo.marca" :readonly="vehiculoExiste" :class="vehiculoExiste ? 'bg-gray-100' : ''"
                                   placeholder="Marca" class="rounded-xl border-gray-200 italic w-full uppercase" required>
                            <input type="text" x-model="formVehiculo.modelo" :readonly="vehiculoExiste" :class="vehiculoExiste ? 'bg-gray-100' : ''"
                                   placeholder="Modelo" class="rounded-xl border-gray-200 italic w-full uppercase" required>
                        </div>

                        <div class="pt-2 border-t border-gray-100">
                            <label class="block text-[10px] font-black text-indigo-600 uppercase mb-2">Datos del Conductor</label>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Identificacion / DNI</label>
                                    <input type="text" x-model="formVehiculo.identificacion_folio" @blur="buscarPersona()"
                                           class="w-full rounded-xl border-gray-200 font-bold focus:ring-indigo-500" required>
                                </div>

                                <select x-model="formVehiculo.tipo_identificacion_id" :disabled="conductorExiste"
                                        :class="conductorExiste ? 'bg-gray-100 cursor-not-allowed' : ''"
                                        class="w-full rounded-xl border-gray-200 font-bold" required>
                                    <option value="">-- Tipo Identificacion --</option>
                                    @foreach($identificaciones as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>

                                <div class="grid grid-cols-2 gap-4">
                                    <input type="text" x-model="formVehiculo.conductor_nombre" :readonly="conductorExiste" :class="conductorExiste ? 'bg-gray-100' : ''"
                                           placeholder="Nombre" class="rounded-xl border-gray-200 italic w-full" required>
                                    <input type="text" x-model="formVehiculo.conductor_apellidos" :readonly="conductorExiste" :class="conductorExiste ? 'bg-gray-100' : ''"
                                           placeholder="Apellidos" class="rounded-xl border-gray-200 italic w-full">
                                </div>
                            </div>
                        </div>

                        <select x-model="formVehiculo.empresa_id" class="w-full rounded-xl border-gray-200 italic">
                            <option value="">-- Seleccionar Empresa --</option>
                            @foreach($empresas as $e) <option value="{{ $e->id }}">{{ $e->nombre }}</option> @endforeach
                        </select>

                        <div class="grid grid-cols-2 gap-4">
                            <select x-model="formVehiculo.motivo_id" class="rounded-xl border-gray-200 italic" required>
                                <option value="">-- Motivo de Entrada --</option>
                                @foreach($motivos as $m) <option value="{{ $m->id }}">{{ $m->nombre }}</option> @endforeach
                            </select>
                            <select x-model="formVehiculo.area_destino_id" class="rounded-xl border-gray-200 italic" required>
                                <option value="">-- Area de Destino --</option>
                                @foreach($areas as $a) <option value="{{ $a->id }}">{{ $a->nombre }}</option> @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Punto de Acceso</label>
                            <select x-model="formVehiculo.punto_acceso_id" class="w-full rounded-xl border-gray-200 italic" required>
                                <option value="">-- Seleccionar Punto --</option>
                                @foreach($puntosAcceso as $p) <option value="{{ $p->id }}">{{ $p->nombre }}</option> @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t pt-6 border-gray-50">
                        <button type="button" @click="resetVehiculo()"
                            class="group flex items-center gap-2 text-[10px] font-black text-red-500 hover:text-gray-400 uppercase tracking-widest transition-colors">
                            <i class="fas fa-eraser group-hover:animate-bounce"></i>
                            <span>Vaciar Formulario</span>
                        </button>

                        <div class="flex items-center gap-4">
                            <button type="button" @click="openModalVehiculo = false; resetVehiculo()"
                                class="text-[11px] font-black text-gray-400 hover:text-gray-600 uppercase tracking-widest">
                                Cancelar
                            </button>

                            <button type="submit"
                                :disabled="estaBloqueadoVehiculo || registrandoVehiculo"
                                :class="estaBloqueadoVehiculo ? 'bg-gray-400 cursor-not-allowed opacity-50' : 'bg-green-600 hover:bg-green-700'"
                                class="flex items-center gap-2 text-white px-6 py-2.5 rounded-xl font-black text-[11px] shadow-lg shadow-green-100 transition-all active:scale-95 uppercase">

                                <template x-if="!estaBloqueadoVehiculo && !registrandoVehiculo">
                                    <span class="flex items-center gap-2">
                                        <i class="fas fa-check-circle"></i> Registrar Entrada
                                    </span>
                                </template>

                                <span x-show="registrandoVehiculo" class="flex items-center gap-2">
                                    <i class="fas fa-spinner animate-spin"></i> Guardando...
                                </span>

                                <span x-show="estaBloqueadoVehiculo" class="flex items-center gap-2">
                                    <i class="fas fa-ban"></i> Acceso Prohibido
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
