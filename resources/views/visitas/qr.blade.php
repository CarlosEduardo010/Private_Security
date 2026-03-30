<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Código QR para Visita Programada
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="text-center">
                        <h3 class="text-lg font-bold mb-4">Folio: {{ $visita->folio }}</h3>
                        <p class="mb-4">Válida desde: {{ $visita->valida_desde }} hasta {{ $visita->valida_hasta }}</p>
                        <p class="mb-4">Visitante: {{ $visita->persona->nombre }} {{ $visita->persona->apellidos }}</p>
                        <p class="mb-4">Empresa: {{ $visita->persona->empresa->nombre ?? 'N/A' }}</p>
                        <p class="mb-4">Área Destino: {{ $visita->areaDestino->nombre ?? 'N/A' }}</p>

                        <div class="mb-4">
                            {!! $qr !!}
                        </div>

                        <p class="text-sm text-gray-600">Escanea este código QR con la cámara de tu dispositivo para activar automáticamente la visita al llegar al condominio.</p>

                        <div class="mt-6">
                            <a href="{{ route('dashboard') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Volver al Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>