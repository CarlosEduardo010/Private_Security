<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Confirmar Activación de Visita
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center">
                        <h3 class="text-lg font-bold mb-4">Folio: {{ $visita->folio }}</h3>
                        <p class="mb-4">Visitante: {{ $visita->persona->nombre }} {{ $visita->persona->apellidos }}</p>
                        <p class="mb-4">Empresa: {{ $visita->persona->empresa->nombre ?? 'N/A' }}</p>
                        <p class="mb-4">Área Destino: {{ $visita->areaDestino->nombre ?? 'N/A' }}</p>
                        <p class="mb-4">Válida desde: {{ $visita->valida_desde }} hasta {{ $visita->valida_hasta }}</p>

                        <p class="mb-6 text-green-600 font-bold">¿Confirmar llegada del visitante?</p>

                        <form action="{{ route('visitas.confirmar', $visita->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Confirmar Llegada
                            </button>
                        </form>

                        <div class="mt-6">
                            <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancelar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>