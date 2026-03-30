<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bitácora de Auditoría del Sistema') }}
        </h2>
    </x-slot>

    <div class="" x-data="{ 
    openFilters: true, 
    openModalChanges: false, 
    selectedLog: null 
    }">
        <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Tarjetas de Estadísticas Estilo Dashboard --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-indigo-500">
                    <p class="text-xs font-medium text-gray-500 uppercase">Total Registros</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
                    <p class="text-xs font-medium text-gray-500 uppercase">Creaciones</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['created'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
                    <p class="text-xs font-medium text-gray-500 uppercase">Actualizaciones</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['updated'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-lg shadow border-l-4 border-red-500">
                    <p class="text-xs font-medium text-gray-500 uppercase">Eliminaciones</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['deleted'] }}</p>
                </div>
            </div>

            {{-- Sección de Filtros --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-700">Filtros de Búsqueda</h3>
                        <button @click="openFilters = !openFilters" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="openFilters" d="M19 9l-7 7-7-7" />
                                <path x-show="!openFilters" d="M5 15l7-7 7 7" />
                            </svg>
                        </button>
                    </div>

                    <form method="GET" action="{{ route('audit_logs.index') }}" x-show="openFilters" x-transition>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Acción</label>
                                <select name="action" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500">
                                    <option value="">Todas</option>
                                    <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Creado</option>
                                    <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Actualizado</option>
                                    <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Eliminado</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Modelo</label>
                                <input type="text" name="model" value="{{ request('model') }}" placeholder="Ej: Vehiculo" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fecha</label>
                                <input type="date" name="date" value="{{ request('date') }}" 
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500">
                            </div>
                            <div class="flex items-end gap-2">
                                <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
                                    Filtrar
                                </button>
                                <a href="{{ route('audit_logs.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition text-center">
                                    Limpiar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Tabla de Auditoría --}}
                <div class="p-0 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Usuario</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Acción</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Modelo</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">IP</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Fecha</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Cambios</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($logs as $log)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $log->user ? $log->user->name : 'Sistema' }}</div>
                                        <div class="text-xs text-gray-500">{{ $log->user ? $log->user->email : '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $color = match($log->action) {
                                                'created' => 'bg-green-100 text-green-800',
                                                'updated' => 'bg-yellow-100 text-yellow-800',
                                                'deleted' => 'bg-red-100 text-red-800',
                                                default => 'bg-blue-100 text-blue-800'
                                            };
                                        @endphp
                                        <span class="{{ $color }} px-2 py-1 rounded-full text-xs font-bold uppercase">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ class_basename($log->model) }} <span class="text-gray-400">#{{ $log->model_id }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-gray-500">
                                        {{ $log->ip_address }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $log->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($log->changes)
                                            <button @click="selectedLog = @json($log, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); openModalChanges = true" 
                                                    class="text-indigo-600 hover:text-indigo-900 transition">
                                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </button>
                                        @else
                                            <span class="text-gray-300">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">No hay registros de auditoría disponibles.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación Estilo Tailwind --}}
                @if($logs->hasPages())
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        </div>
        {{-- Modal de Detalles de Cambios --}}
<div x-show="openModalChanges" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     x-cloak 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="openModalChanges = false">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <div class="bg-indigo-600 px-4 py-3 flex justify-between items-center">
                <h3 class="text-lg font-bold text-white">Detalles del Cambio</h3>
                <button @click="openModalChanges = false" class="text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-6 bg-white">
                <template x-if="selectedLog">
                    <div>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="p-3 bg-gray-50 rounded">
                                <p class="text-xs text-gray-500 uppercase font-bold">Modelo</p>
                                <p class="text-sm text-gray-800" x-text="selectedLog.model.split('\\').pop()"></p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded">
                                <p class="text-xs text-gray-500 uppercase font-bold">Fecha y Hora</p>
                                <p class="text-sm text-gray-800" x-text="new Date(selectedLog.created_at).toLocaleString()"></p>
                            </div>
                        </div>

                        <h4 class="font-bold text-gray-700 mb-3 text-sm uppercase">Comparativa de Valores</h4>
                        <div class="overflow-hidden border border-gray-200 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Campo</th>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Anterior</th>
                                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-500 uppercase">Nuevo</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <template x-for="(value, key) in selectedLog.changes.after" :key="key">
                                        <tr>
                                            <td class="px-4 py-2 text-sm font-bold text-gray-700" x-text="key"></td>
                                            <td class="px-4 py-2 text-sm text-red-600 bg-red-50" x-text="selectedLog.changes.before[key] || 'N/A'"></td>
                                            <td class="px-4 py-2 text-sm text-green-600 bg-green-50" x-text="value"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>
            </div>

            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" 
                        @click="openModalChanges = false" 
                        class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:w-auto sm:text-sm transition">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
    </div>
    
</x-app-layout>
