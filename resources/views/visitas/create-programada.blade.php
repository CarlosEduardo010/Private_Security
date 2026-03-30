<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Visita Programada') }}
        </h2>
    </x-slot>

    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('visitas.programadas.store') }}" method="POST">
                        @csrf
                        @if ($errors->any())
                            <div class="mb-4 bg-red-600 text-white p-3 rounded">
                                <p class="font-bold text-sm mb-1">Error al registrar</p>
                                @foreach ($errors->all() as $error)
                                    <p class="text-xs">{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium">Tipo de Identificación</label>
                                <select name="tipo_identificacion_id" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                    <option value="">-- Seleccionar Tipo --</option>
                                    @foreach($identificaciones as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            

                            <div class="grid gap-4">
                                <div>
                                    <label class="block text-sm font-medium">Nombre(s)</label>
                                    <input type="text" name="nombre" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                </div>
                                
                            </div>
                            <div class="grid gap-4">
                                <div>
                                    <label class="block text-sm font-medium">Apellidos</label>
                                    <input type="text" name="apellidos" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium">Empresa</label>
                                <select name="empresa_id" class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">-- NA --</option>
                                    @foreach($empresas as $empresa)
                                        <option value="{{ $empresa->id }}">{{ $empresa->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium">Motivo</label>
                                    <select name="motivo_id" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                        @foreach($motivos as $motivo)
                                            <option value="{{ $motivo->id }}">{{ $motivo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Área Destino</label>
                                    <select name="area_destino_id" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                        @foreach($areas as $area)
                                            <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium">Punto de Acceso</label>
                                <select name="punto_acceso_id" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                    <option value="">-- Seleccionar Punto --</option>
                                    @foreach($puntosAcceso as $p)
                                        <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium">Válida Desde</label>
                                    <input type="datetime-local" name="valida_desde" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium">Válida Hasta</label>
                                    <input type="datetime-local" name="valida_hasta" class="w-full rounded-md border-gray-300 shadow-sm" required>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded font-medium hover:bg-gray-100">Cancelar</a>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded font-bold hover:bg-blue-700">Crear Visita Programada</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>