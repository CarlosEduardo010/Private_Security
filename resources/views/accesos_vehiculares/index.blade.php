<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historial de Accesos Vehiculares
        </h2>
    </x-slot>

    <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="GET" action="{{ route('vehiculos.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Placa</label>
                    <input type="text" name="placa" value="{{ request('placa') }}" placeholder="ABC-123" class="w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Conductor</label>
                    <input type="text" name="conductor" value="{{ request('conductor') }}" placeholder="Nombre o apellidos" class="w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Desde</label>
                    <input type="date" name="desde" value="{{ request('desde') }}" class="w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Hasta</label>
                    <input type="date" name="hasta" value="{{ request('hasta') }}" class="w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Empresa</label>
                    <select name="empresa_id" class="w-full rounded-md border-gray-300">
                        <option value="">-- Todas --</option>
                        @foreach($empresas as $e)
                            <option value="{{ $e->id }}" @selected(request('empresa_id') == $e->id)>{{ $e->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Área Destino</label>
                    <select name="area_destino_id" class="w-full rounded-md border-gray-300">
                        <option value="">-- Todas --</option>
                        @foreach($areas as $a)
                            <option value="{{ $a->id }}" @selected(request('area_destino_id') == $a->id)>{{ $a->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded text-xs font-bold uppercase">Buscar</button>
                    <a href="{{ route('vehiculos.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-xs font-bold uppercase">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-3 py-2 text-left">Folio</th>
                        <th class="px-3 py-2 text-left">Vehículo</th>
                        <th class="px-3 py-2 text-left">Placa</th>
                        <th class="px-3 py-2 text-left">Conductor</th>
                        <th class="px-3 py-2 text-left">Empresa</th>
                        <th class="px-3 py-2 text-left">Área</th>
                        <th class="px-3 py-2 text-left">Punto Acceso</th>
                        <th class="px-3 py-2 text-left">Entrada</th>
                        <th class="px-3 py-2 text-left">Salida</th>
                        <th class="px-3 py-2 text-left">Estatus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($accesos as $a)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 font-mono text-xs">{{ $a->folio }}</td>
                            <td class="px-3 py-2">{{ $a->vehiculo->marca ?? 'Vehículo' }} {{ $a->vehiculo->modelo ?? '' }}</td>
                            <td class="px-3 py-2">{{ $a->vehiculo->placa ?? 'N/A' }}</td>
                            <td class="px-3 py-2">{{ $a->conductor->nombre ?? 'N/A' }} {{ $a->conductor->apellidos ?? '' }}</td>
                            <td class="px-3 py-2">{{ $a->conductor->empresa->nombre ?? 'Sin Empresa' }}</td>
                            <td class="px-3 py-2">{{ $a->areaDestino->nombre ?? 'N/A' }}</td>
                            <td class="px-3 py-2">{{ $a->puntoAcceso->nombre ?? 'N/A' }}</td>
                            <td class="px-3 py-2">{{ optional($a->fecha_hora_entrada)->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-2">{{ optional($a->fecha_hora_salida)->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-2">{{ $a->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-4 text-center text-gray-500">No hay registros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $accesos->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
