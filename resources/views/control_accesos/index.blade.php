<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight italic">
                <i class="fas fa-map-marker-alt text-indigo-600 mr-2"></i> {{ __('Gestión de Infraestructura: Puntos de Acceso') }}
            </h2>
        </div>
    </x-slot>

    <div class="" x-data="{ openModal: false }">
        <div class="mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-6 mb-6 ">
                <button @click="openModal = true" x-data="{}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-xl font-bold shadow-lg transition uppercase text-xs tracking-widest col-start-6 p-5">
                <i class="fas fa-plus mr-2"></i> Agregar Caseta/Punto
            </button>
            </div>
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-200">
                <div class="p-6">
                    
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead >
                            <tr class="bg-gray-100">
                                <th class="text-left px-4 py-2 font-semibold">Nombre del Punto</th>
                                <th class="text-left px-4 py-2 font-semibold">Tipo de Acceso</th>
                                <th class="text-left px-4 py-2 font-semibold">Ubicación / Detalles</th>
                                <th class="text-left px-4 py-2 font-semibold">Estatus</th>
                                <th class="text-left px-4 py-2 font-semibold">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($puntos as $punto)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-3">{{ $punto->nombre }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full font-bold {{ $punto->tipo === 'VEHICULAR' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $punto->tipo }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $punto->ubicacion_desc ?? 'Sin descripción' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full font-bold {{ $punto->activo ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $punto->activo ? '● Operativo' : '○ Fuera de Servicio' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    {{-- Botón de Toggle Estatus --}}
                                    <form action="{{ route('control_accesos.puntos.toggle', $punto->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                title="{{ $punto->activo ? 'Poner fuera de servicio' : 'Habilitar punto' }}"
                                                class="transition-colors {{ $punto->activo ? 'text-orange-500 hover:text-orange-700' : 'text-green-600 hover:text-green-800' }}">
                                            <i class="fas {{ $punto->activo ? 'fa-hand-paper' : 'fa-check-circle' }}"></i>
                                            <span class="text-[10px] font-bold ml-1 uppercase">
                                                {{ $punto->activo ? 'Inhabilitar' : 'Activar' }}
                                            </span>
                                        </button>
    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $puntos->links() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal para Nuevo Punto --}}
        <div x-show="openModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-900 opacity-75" @click="openModal = false"></div>
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md z-10 overflow-hidden border-t-8 border-indigo-600">
                    <form action="{{ route('control_accesos.puntos.store') }}" method="POST" class="p-8">
                        @csrf
                        <h3 class="text-xl font-black text-gray-800 mb-6 uppercase italic">Nuevo Punto de Acceso</h3>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nombre Identificador</label>
                                <input type="text" name="nombre" placeholder="Ej: Caseta Principal Norte" class="w-full rounded-xl border-gray-300 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tipo</label>
                                <select name="tipo" class="w-full rounded-xl border-gray-300">
                                    <option value="PEATONAL">Solo Peatonal</option>
                                    <option value="VEHICULAR">Solo Vehicular</option>
                                    <option value="MIXTO">Mixto (Ambos)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Observaciones</label>
                                <textarea name="ubicacion_desc" rows="2" class="w-full rounded-xl border-gray-300 italic text-sm"></textarea>
                            </div>
                        </div>
                        <div class="mt-8 flex justify-end gap-3">
                            <button type="button" @click="openModal = false" class="text-sm font-bold text-gray-400">Cerrar</button>
                            <button type="submit" class="bg-indigo-600 text-white px-8 py-2 rounded-xl font-bold shadow-md">Guardar Punto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
