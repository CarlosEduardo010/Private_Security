<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catalogo de Areas de Destino</h2>
        </div>
    </x-slot>

    <div class="mx-auto sm:px-6 lg:px-8" x-data="{
        open: false,
        editMode: false,
        filterStatus: 'todos',
        items: @js($areas_destino->items()),
        inquilinos: @js($inquilinos),
        fotoFile: null,
        fotoPreview: null,
        submitError: '',
        item: {
            id: '', nombre: '', tipo: 'AREA_COMUN', activo: true,
            costo: 0, tipo_renta: 'mensual', inquilino_id: '', dia_pago_vencimiento: 5
        },

        openCreate() {
            this.editMode = false;
            this.submitError = '';
            this.item = {
                id: '', nombre: '', tipo: 'AREA_COMUN', activo: true,
                costo: 0, tipo_renta: 'mensual', inquilino_id: '', dia_pago_vencimiento: ''
            };
            this.fotoFile = null;
            this.fotoPreview = null;
            this.open = true;
        },

        openEdit(area) {
            this.editMode = true;
            this.submitError = '';
            this.item = {
                ...area,
                costo: area.renta?.costo || 0,
                tipo_renta: area.renta?.tipo || 'mensual',
                inquilino_id: area.inquilino_asignado?.inquilino_id ?? '',
                dia_pago_vencimiento: area.inquilino_asignado?.dia_pago_vencimiento ?? ''
            };
            this.fotoFile = null;
            this.fotoPreview = area.foto_url || null;
            this.open = true;
        },

        async submitForm() {
        this.submitError = '';
        const form = new FormData();

        if (this.item.id) form.append('id', this.item.id);

        form.append('nombre', this.item.nombre || '');
        form.append('tipo', this.item.tipo || 'AREA_COMUN');
        form.append('activo', this.item.activo ? 1 : 0);
        form.append('costo', this.item.costo ?? 0);
        form.append('tipo_renta', this.item.tipo_renta || 'mensual');

        // ✅ SOLO enviar si realmente tiene valor
        if (this.item.inquilino_id) {
            form.append('inquilino_id', this.item.inquilino_id);
        }

        if (this.item.dia_pago_vencimiento) {
            form.append('dia_pago_vencimiento', this.item.dia_pago_vencimiento);
        }

        if (this.fotoFile) {
            form.append('foto', this.fotoFile);
        }

        const response = await fetch('{{ route('catalogos.areas_destino.store') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: form
        });

            if (!response.ok) {
                const err = await response.json().catch(() => ({}));
                let msg = err?.message || err?.error || `Error HTTP ${response.status}`;

                if (err?.errors && typeof err.errors === 'object') {
                    const lines = Object.entries(err.errors)
                        .map(([field, messages]) => `${field}: ${(messages || []).join(', ')}`);
                    if (lines.length) msg += `\n${lines.join('\n')}`;
                }

                if (err?.debug_details) {
                    msg += `\nDetalle: ${err.debug_details}`;
                }

                this.submitError = msg;
                console.error('Error al guardar area de destino', { status: response.status, err });
                return;
            }

            const data = await response.json();
            const index = this.items.findIndex(i => i.id == data.id);
            if (index !== -1) {
                this.items[index] = data;
            } else {
                this.items.unshift(data);
            }

            this.open = false;
            this.fotoFile = null;
            this.fotoPreview = null;
            this.submitError = '';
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
                    + Nueva Area
                </button>
            </div>

            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="text-left px-4 py-2 font-semibold">Nombre</th>
                        <th class="text-left px-4 py-2 font-semibold">Tipo</th>
                        <th class="text-left px-4 py-2 font-semibold">Estado</th>
                        <th class="text-right px-4 py-2 font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="area in filteredItems" :key="area.id">
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2" x-text="area.nombre"></td>
                            <td class="px-4 py-2">
                                <span x-show="area.tipo === 'AREA_COMUN'" class="bg-blue-100 text-blue-800 rounded-md px-2 py-1">Area comun</span>
                                <span x-show="area.tipo === 'CASA_DEPARTAMENTO'" class="bg-purple-100 text-purple-800 rounded-md px-2 py-1">Casa/Departamento</span>
                            </td>
                            <td class="px-4 py-2">
                                <span x-show="area.activo" class="bg-green-100 text-green-800 rounded-md px-2 py-1">Activo</span>
                                <span x-show="!area.activo" class="bg-red-100 text-red-800 rounded-md px-2 py-1">Inactivo</span>
                            </td>
                            <td class="px-4 py-2 text-right">
                                <button @click="openEdit(area)" class="text-blue-600 hover:underline text-sm">Editar</button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredItems.length === 0">
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">Sin registros</td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4">
                {{ $areas_destino->links() }}
            </div>
        </div>

        <div x-show="open" x-cloak class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg" @click.away="open = false">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4" x-text="editMode ? 'Editar Area' : 'Nueva Area'"></h3>
                    <form @submit.prevent="submitForm">
                        <div x-show="submitError" class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700 whitespace-pre-line" x-text="submitError"></div>
                        <input type="hidden" x-model="item.id">
                        <div class="space-y-4">
                            <div>
                                <x-input-label value="Nombre" />
                                <x-text-input x-model="item.nombre" class="w-full mt-2" required />
                            </div>
                            <div>
                                <x-input-label value="Foto (opcional)" />
                                <input type="file" accept="image/*" class="w-full mt-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" @change="fotoFile = $event.target.files[0]; fotoPreview = fotoFile ? URL.createObjectURL(fotoFile) : null;" />
                                <div class="mt-3" x-show="fotoPreview">
                                    <img :src="fotoPreview" alt="Vista previa" class="h-32 w-full object-cover rounded-lg border border-gray-200" />
                                </div>
                            </div>
                            <div>
                                <x-input-label value="Tipo" />
                                <select x-model="item.tipo" class="w-full mt-2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="AREA_COMUN">Area comun</option>
                                    <option value="CASA_DEPARTAMENTO">Casa / Departamento</option>
                                </select>
                            </div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" x-model="item.activo" class="rounded text-indigo-600">
                                <span class="ml-2 text-sm">Activo</span>
                            </label>
                        </div>
                        @if(in_array(auth()->user()->role->nombre, ['Super_admin', 'Administrador_Seguridad']))
                        <div class="mt-6 p-4 bg-indigo-50 rounded-2xl border border-indigo-100 space-y-4">
                            <h4 class="text-xs font-black text-indigo-700 uppercase italic">Configuracion Administrativa</h4>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label value="Costo de Renta" />
                                    <x-text-input type="number" x-model="item.costo" class="w-full mt-1" step="0.01" />
                                </div>
                                <div>
                                    <x-input-label value="Tipo de Cobro" />
                                    <select x-model="item.tipo_renta" class="w-full mt-1 border-gray-300 rounded-md shadow-sm text-sm">
                                        <option value="mensual">Mensual (Renta)</option>
                                        <option value="dia">Por Dia (Evento)</option>
                                        <option value="hora">Por Hora (Reserva)</option>
                                    </select>
                                </div>
                            </div>

                            <div x-show="item.tipo === 'CASA_DEPARTAMENTO'">
                                <x-input-label value="Asignar Inquilino Responsable" />
                                <select x-model="item.inquilino_id" class="w-full mt-1 border-gray-300 rounded-md shadow-sm text-sm">
                                    <option value="">-- Sin inquilino --</option>
                                    <template x-for="user in inquilinos" :key="user.id">
                                        <option :value="user.id" x-text="user.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div x-show="item.tipo === 'CASA_DEPARTAMENTO'" class="mt-4">
                            <x-input-label value="Día de vencimiento mensual (1-31)" />
                            <x-text-input type="number" min="1" max="31" x-model.number="item.dia_pago_vencimiento" class="w-full mt-1" />
                        </div>
                        </div>
                        @endif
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
