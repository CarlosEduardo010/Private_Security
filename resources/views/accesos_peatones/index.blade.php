<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historial de Accesos Peatonales
        </h2>
    </x-slot>

    <div class="mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <form method="GET" action="{{ route('visitas.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 ">Desde</label>
                    <input type="date" name="desde" value="{{ request('desde') }}" class="w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Hasta</label>
                    <input type="date" name="hasta" value="{{ request('hasta') }}" class="w-full rounded-md border-gray-300">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 col-span-2">Persona</label>
                    <input type="text" name="persona" value="{{ request('persona') }}" placeholder="Nombre o apellidos" class="w-full rounded-md border-gray-300">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 col-span-2">Identificación</label>
                    <input type="text" name="identificacion" value="{{ request('identificacion') }}" placeholder="Folio / DNI" class="w-full rounded-md border-gray-300">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 col-span-2">Tipo de peaton</label>
                    <select name="tipo_persona" class="w-full rounded-md border-gray-300">
                        <option value="">-- Todos --</option>
                        <option value="visitante" @selected(request('tipo_persona') === 'visitante')>Visitante</option>
                        <option value="inquilino" @selected(request('tipo_persona') === 'inquilino')>Inquilino</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 col-span-2">Empresa</label>
                    <select name="empresa_id" class="w-full rounded-md border-gray-300">
                        <option value="">-- Todas --</option>
                        @foreach($empresas as $e)
                            <option value="{{ $e->id }}" @selected(request('empresa_id') == $e->id)>{{ $e->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1 col-span-2">Área Destino</label>
                    <select name="area_destino_id" class="w-full rounded-md border-gray-300">
                        <option value="">-- Todas --</option>
                        @foreach($areas as $a)
                            <option value="{{ $a->id }}" @selected(request('area_destino_id') == $a->id)>{{ $a->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3 flex gap-2">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-xs font-bold uppercase">Buscar</button>
                    <a href="{{ route('visitas.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-xs font-bold uppercase">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-3 py-2 text-left">Folio</th>
                        <th class="px-3 py-2 text-left">Persona</th>
                        <th class="px-3 py-2 text-left">Identificación</th>
                        <th class="px-3 py-2 text-left">Empresa</th>
                        <th class="px-3 py-2 text-left">Área</th>
                        <th class="px-3 py-2 text-left">Punto Acceso</th>
                        <th class="px-3 py-2 text-left">Entrada</th>
                        <th class="px-3 py-2 text-left">Salida</th>
                        <th class="px-3 py-2 text-left">Estatus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($visitas as $v)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 font-mono text-xs">{{ $v->folio }}</td>
                            <td class="px-3 py-2">{{ $v->persona->nombre ?? 'N/A' }} {{ $v->persona->apellidos ?? '' }}</td>
                            <td class="px-3 py-2">{{ $v->persona->identificacion_folio ?? 'N/A' }}</td>
                            <td class="px-3 py-2">{{ $v->persona->empresa->nombre ?? 'Sin Empresa' }}</td>
                            <td class="px-3 py-2">{{ $v->areaDestino->nombre ?? 'N/A' }}</td>
                            <td class="px-3 py-2">{{ $v->puntoAcceso->nombre ?? 'N/A' }}</td>
                            <td class="px-3 py-2">{{ optional($v->fecha_hora_entrada)->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-2">{{ optional($v->fecha_hora_salida)->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-2">{{ $v->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-4 text-center text-gray-500">No hay registros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-4">
                {{ $visitas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
