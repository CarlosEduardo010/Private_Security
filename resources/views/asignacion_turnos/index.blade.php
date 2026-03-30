<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight italic">
                <i class="fas fa-user-clock text-green-600 mr-2"></i> {{ __('Asignación de Personal y Turnos') }}
            </h2>
        </div>
    </x-slot>

    <div class="" x-data="{ openModal: false }">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-6 mb-6 ">
                <button @click="openModal = true" x-data="{}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl font-bold shadow-lg transition uppercase text-xs tracking-widest col-start-6 p-5">
                <i class="fas fa-calendar-plus mr-2"></i> Nueva Asignación
            </button>
            </div>
            {{-- Botón para abrir el Modal --}}
            
            {{-- Tabla de Asignaciones (Ahora ocupa el lugar principal) --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-200">
                
               
                <div class="p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="text-left px-4 py-2 font-semibold">Personal de Seguridad</th>
                            <th class="text-left px-4 py-2 font-semibold">Punto / Caseta</th>
                            <th class="text-left px-4 py-2 font-semibold">Horario / Turno</th>
                            <th class="text-left px-4 py-2 font-semibold">Fecha de Servicio</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($asignaciones as $asig)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $asig->usuario }}</td>
                            <td class="px-4 py-3">{{ $asig->punto }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded-full font-bold">
                                    {{ $asig->turno }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $asig->fecha }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $asignaciones->links() }}
                </div>
                </div>
            </div>
        </div>

        {{-- MODAL DE ASIGNACIÓN --}}
        <div x-show="openModal" 
             class="fixed inset-0 z-50 overflow-y-auto" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-cloak>
            
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                {{-- Fondo oscuro --}}
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="openModal = false">
                    <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                {{-- Contenido del Modal --}}
                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border-t-8 border-green-500">
                    <form action="{{ route('control_accesos.asignar_turno') }}" method="POST">
                        @csrf
                        <div class="bg-white px-8 py-8">
                            <h3 class="text-xl font-black text-gray-800 mb-6 uppercase italic flex items-center">
                                <i class="fas fa-clipboard-check text-green-500 mr-3"></i> Programar Servicio
                            </h3>

                            <div class="space-y-5">
                                {{-- Guardia --}}
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1 tracking-widest">Guardia Responsable</label>
                                    <select name="user_id" class="w-full rounded-xl border-gray-200 text-sm font-bold focus:ring-green-500 focus:border-green-500" required>
                                        <option value="" disabled selected>Seleccionar personal...</option>
                                        @foreach($usuarios as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Punto y Turno en dos columnas --}}
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1 tracking-widest">Punto de Acceso</label>
                                        <select name="punto_acceso_id" class="w-full rounded-xl border-gray-200 text-sm focus:ring-green-500" required>
                                            @foreach($puntos as $p)
                                                <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1 tracking-widest">Horario</label>
                                        <select name="turno_id" class="w-full rounded-xl border-gray-200 text-sm focus:ring-green-500" required>
                                            @foreach($turnos as $t)
                                                <option value="{{ $t->id }}">{{ $t->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Fecha --}}
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1 tracking-widest">Fecha de Servicio</label>
                                    <input type="date" name="fecha" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border-gray-200 text-sm font-mono focus:ring-green-500" required>
                                </div>

                                <input type="hidden" name="rol_operativo" value="Guardia">
                            </div>
                        </div>

                        {{-- Botones de acción --}}
                        <div class="bg-gray-50 px-8 py-4 flex justify-end gap-3 border-t">
                            <button type="button" @click="openModal = false" class="text-xs font-black text-gray-400 uppercase tracking-widest hover:text-gray-600 transition">
                                Cancelar
                            </button>
                            <button type="submit" class="bg-green-600 text-white px-8 py-2 rounded-xl font-black text-xs shadow-md hover:bg-green-700 transition uppercase tracking-widest">
                                Confirmar Asignación
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
