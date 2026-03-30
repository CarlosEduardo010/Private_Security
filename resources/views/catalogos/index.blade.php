<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestión de Catálogos</h2>
    </x-slot>

    <div class="mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <a href="{{ route('catalogos.empresas.index') }}" class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Empresas</h3>
                        <p class="text-xs text-gray-500 mt-1">Administrar empresas activas</p>
                    </div>
                    <i class="fas fa-building text-indigo-600 text-2xl"></i>
                </div>
            </a>

            <a href="{{ route('catalogos.areas_destino.index') }}" class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Areas de Destino</h3>
                        <p class="text-xs text-gray-500 mt-1">Administrar Ã¡reas internas</p>
                    </div>
                    <i class="fas fa-map-marker-alt text-green-600 text-2xl"></i>
                </div>
            </a>

            <a href="{{ route('catalogos.motivos_visita.index') }}" class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Motivos de Visita</h3>
                        <p class="text-xs text-gray-500 mt-1">Catálogo de motivos</p>
                    </div>
                    <i class="fas fa-clipboard-list text-orange-600 text-2xl"></i>
                </div>
            </a>

            <a href="{{ route('catalogos.tipos_identificacion.index') }}" class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Tipos de IdentificaciÃ³n</h3>
                        <p class="text-xs text-gray-500 mt-1">Catálogo de identificaciones</p>
                    </div>
                    <i class="fas fa-id-card text-purple-600 text-2xl"></i>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>
