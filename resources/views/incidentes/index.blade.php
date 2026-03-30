<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Incidentes y Novedades') }}
            </h2>
        </div>
    </x-slot>

    <div class="" x-data="{ openModal: false }">
        <div class=" mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-end">
                <button @click="openModal = true" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold transition flex items-center shadow-lg">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Registrar Incidente
                </button>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="text-left px-4 py-2 font-semibold">Folio / Fecha</th>
                            <th class="text-left px-4 py-2 font-semibold">Tipo e Incidente</th>
                            <th class="text-left px-4 py-2 font-semibold">Prioridad</th>
                            <th class="text-left px-4 py-2 font-semibold">Estatus</th>
                            <th class="text-left px-4 py-2 font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($incidentes as $incidente)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="text-sm font-bold text-indigo-600">{{ $incidente->folio }}</div>
                                    <div class="text-xs text-gray-500">{{ $incidente->fecha_hora ? $incidente->fecha_hora->format('d/m/Y H:i') : $incidente->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $incidente->tipo }}</div>
                                    <div class="text-xs text-gray-500 truncate w-48">{{ $incidente->descripcion }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full font-bold 
                                        {{ $incidente->prioridad === 'ALTA' ? 'bg-red-100 text-red-800' : ($incidente->prioridad === 'MEDIA' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ $incidente->prioridad }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class=" uppercase px-2 py-1 border rounded shadow-sm bg-gray-50">
                                        {{ $incidente->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('audit_logs.index', ['model' => 'incidentes', 'model_id' => $incidente->id]) }}" 
                                       class=" text-gray-400 hover:text-indigo-600 transition" title="Ver Auditoría">
                                        <i class="fas fa-history text-lg"></i>
                                    </a>
                                    <a href="{{ route('incidentes.show', $incidente->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">Ver Detalles</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    No se han registrado incidentes aún.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 bg-gray-50 border-t">
                    {{ $incidentes->links() }}
                </div>
            </div>
        </div>

        <div x-show="openModal" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak>
    
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 opacity-75" @click="openModal = false"></div>

        <div class="bg-white rounded-xl shadow-xl transform transition-all sm:max-w-lg sm:w-full z-10">
            <form action="{{ route('incidentes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                        <i class="fas fa-edit text-red-600 mr-2"></i> {{ __('Nuevo Reporte de Incidente') }} [cite: 463]
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Tipo de Evento</label>
                            <select name="tipo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-red-500" required>
                                <option value="ALTERCADO">Altercado / Pelea</option>
                                <option value="OBJETO_EXTRAVIADO">Objeto Extraviado</option>
                                <option value="ROBO">Robo</option>
                                <option value="ACCESO_DENEGADO">Acceso Denegado</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Prioridad</label>
                            <div class="mt-2 flex gap-4">
                                <label class="flex items-center text-sm"><input type="radio" name="prioridad" value="BAJA" checked class="mr-2"> Baja</label>
                                <label class="flex items-center text-sm"><input type="radio" name="prioridad" value="MEDIA" class="mr-2"> Media</label>
                                <label class="flex items-center text-sm"><input type="radio" name="prioridad" value="ALTA" class="mr-2 text-red-600"> Alta</label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Descripción</label>
                            <textarea name="descripcion" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-red-500" required></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700">Evidencias (Fotos)</label>
                            <input type="file" name="fotos[]" multiple accept="image/*" class="mt-1 block w-full text-sm">
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                    <button type="button" @click="openModal = false" class="font-bold text-gray-600">Cancelar</button>
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg font-bold">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
    </div> </x-app-layout>