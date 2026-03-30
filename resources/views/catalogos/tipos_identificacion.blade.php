<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catálogo de Tipos de Identificación</h2>
        </div>
    </x-slot>

    <div class="mx-auto sm:px-6 lg:px-8" x-data="{
        open: false,
        editMode: false,
        filterStatus: 'todos',
        items: @js($tipos_identificacion->items()),
        item: { id: '', nombre: '', activo: true },
        openCreate() {
            this.editMode = false;
            this.item = { id: '', nombre: '', activo: true };
            this.open = true;
        },
        openEdit(tipo) {
            this.editMode = true;
            this.item = { ...tipo };
            this.open = true;
        },
        async submitForm() {
            const response = await fetch('{{ route('catalogos.tipos_identificacion.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(this.item)
            });

            if (!response.ok) return;
            const data = await response.json();
            const index = this.items.findIndex(i => i.id == data.id);
            if (index !== -1) {
                this.items[index] = data;
            } else {
                this.items.unshift(data);
            }
            this.open = false;
        },
        get filteredItems() {
            if (this.filterStatus === 'activos') return this.items.filter(i => i.activo);
            if (this.filterStatus === 'inactivos') return this.items.filter(i => !i.activo);
            return this.items;
        }
    }">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex gap-2">
                    <button @click="filterStatus = 'todos'" :class="filterStatus === 'todos' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-3 py-1 rounded-full text-sm font-medium hover:shadow transition">
                        Todos
                    </button>
                    <button @click="filterStatus = 'activos'" :class="filterStatus === 'activos' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-3 py-1 rounded-full text-sm font-medium hover:shadow transition">
                        Activos
                    </button>
                    <button @click="filterStatus = 'inactivos'" :class="filterStatus === 'inactivos' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-3 py-1 rounded-full text-sm font-medium hover:shadow transition">
                        Inactivos
                    </button>
                </div>
                <button class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700 transition" @click="openCreate()">
                    + Nuevo Tipo
                </button>
            </div>

            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="text-left px-4 py-2 font-semibold">Nombre</th>
                        <th class="text-left px-4 py-2 font-semibold">Estado</th>
                        <th class="text-right px-4 py-2 font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="tipo in filteredItems" :key="tipo.id">
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2" x-text="tipo.nombre"></td>
                            <td class="px-4 py-2">
                                <span x-show="tipo.activo" class="bg-green-100 text-green-800 rounded-md px-2 py-1">Activo</span>
                                <span x-show="!tipo.activo" class="bg-red-100 text-red-800 rounded-md px-2 py-1">Inactivo</span>
                            </td>
                            <td class="px-4 py-2 text-right">
                                <button @click="openEdit(tipo)" class="text-blue-600 hover:underline text-sm">Editar</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredItems.length === 0">
                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">Sin registros</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4">
                {{ $tipos_identificacion->links() }}
            </div>
        </div>

        <div x-show="open" x-cloak class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg" @click.away="open = false">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4" x-text="editMode ? 'Editar Tipo' : 'Nuevo Tipo'"></h3>
                    <form @submit.prevent="submitForm">
                        <input type="hidden" x-model="item.id">
                        <div class="space-y-4">
                            <div>
                                <x-input-label value="Nombre" />
                                <x-text-input x-model="item.nombre" class="w-full mt-2" required />
                            </div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" x-model="item.activo" class="rounded text-indigo-600">
                                <span class="ml-2 text-sm">Activo</span>
                            </label>
                        </div>
                        <div class="mt-8 flex justify-end gap-3">
                            <button type="button" @click="open = false" class="px-4 py-2 bg-gray-100 rounded-lg">Cancelar</button>
                            <x-primary-button>Guardar</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</x-app-layout>
