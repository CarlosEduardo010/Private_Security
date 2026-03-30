<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-user-slash text-red-600 mr-2"></i> {{ __('Gestión de Lista Negra (Bloqueos)') }}
            </h2>
            </div>
    </x-slot>

    <div class="" x-data="{ openModal: {{ $errors->any() ? 'true' : 'false' }} }">
        <div class="mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-end">
                <button @click="openModal = true" class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-lg font-bold text-sm shadow-md transition">
                    <i class="fas fa-plus mr-2"></i> Nuevo Bloqueo
                </button>
            </div>

            <div class="mb-6 bg-white p-4 rounded-lg shadow-sm border flex gap-4">
                <input type="text" placeholder="Buscar por DNI o Placa..." class="flex-1 rounded-md border-gray-300 shadow-sm focus:ring-red-500 focus:border-red-500">
                <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold italic">Filtrar</button>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase italic">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase italic">Identificador (DNI/Placa)</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase italic">Sujeto / Vehículo</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase italic">Motivo de Bloqueo</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase italic">Estatus</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase italic">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($bloqueos as $bloqueo)
                        <tr class="hover:bg-red-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $bloqueo->identificador }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold">{{ $bloqueo->nombre_referencia }}</div>
                                <div class="text-xs text-gray-500">{{ $bloqueo->sujeto_tipo }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 italic">
                                {{ Str::limit($bloqueo->motivo, 50) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-bold {{ $bloqueo->estatus === 'ACTIVO' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $bloqueo->estatus }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-indigo-600 hover:text-indigo-900 font-bold mr-3">Editar</button>
                                <form action="{{ route('bloqueos.toggle', $bloqueo->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="text-red-600 font-bold italic border-b border-red-200">Desbloquear</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4">
                    {{ $bloqueos->links() }}
                </div>
            </div>
        </div>

        <div x-show="openModal" 
             class="fixed inset-0 z-50 overflow-y-auto" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-cloak>
            
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="openModal = false">
                    <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
                </div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border-t-4 border-red-600">
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('bloqueos.store') }}" method="POST">
                        @csrf
                        <div class="bg-white px-6 py-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center italic">
                                <i class="fas fa-ban text-red-600 mr-2"></i> Registrar en Lista Negra
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 uppercase">Tipo de Bloqueo</label>
                                    <select name="sujeto_tipo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-red-500 focus:border-red-500 text-sm" required>
                                        <option value="PERSONA">Persona (Visitante/Proveedor)</option>
                                        <option value="VEHICULO">Vehículo (Placa)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 uppercase">Identificador (DNI / Placa)</label>
                                    <input type="text" name="identificador" placeholder="Ej: 4567890 o ABC-123" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-red-500 focus:border-red-500 text-sm font-bold" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 uppercase">Motivo del Bloqueo</label>
                                    <textarea name="motivo" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-red-500 text-sm italic" required></textarea>
                                </div>
                                </div>
                        </div>

                        <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t">
                            <button type="button" @click="openModal = false" class="text-sm font-bold text-gray-500">Cancelar</button>
                            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg font-bold text-sm shadow-md">Activar Bloqueo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
