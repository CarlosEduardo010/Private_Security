<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            QR Leido Correctamente
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="text-center">
                        <h3 class="text-lg font-bold mb-4 text-green-600">QR Leido Correctamente</h3>
                        <p class="mb-4">Folio: {{ $visita->folio }}</p>

                        @isset($movimiento)
                          <!--   <p class="mb-4">Movimiento: {{ $movimiento }}</p>-->
                            <p class="mb-4">Hora: {{ $visita->fecha_hora_entrada }}</p>
                        @else
                            <p class="mb-4">Visitante: {{ optional($visita->persona)->nombre }} {{ optional($visita->persona)->apellidos }}</p>
                            <p class="mb-4">Hora de entrada: {{ $visita->fecha_hora_entrada }}</p>
                        @endisset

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
