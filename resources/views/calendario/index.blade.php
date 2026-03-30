<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight flex items-center">
            <i class="fas fa-shield-alt mr-2"></i> {{ __('Calendario de Control') }}
        </h2>
    </x-slot>
    {{-- Librerías de FullCalendar desde CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales-all.global.min.js"></script>

    <style>
        /* Estilos del calendario */
        #calendar { 
            min-height: 500px;
            max-height: 750px;
            font-size: 0.9rem;
        }
        
        /* Tamaño de celdas del día */
        .fc .fc-daygrid-day { 
            height: 100px;
        }
        
        .fc .fc-daygrid-day-frame { 
            min-height: 100px;
        }
        
        .fc .fc-col-header-cell { 
            padding: 8px 4px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .fc .fc-daygrid-day-number { 
            padding: 6px 4px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .fc .fc-event { 
            font-size: 0.8rem;
            padding: 3px 6px;
            border-radius: 4px;
        }
        
        .fc .fc-toolbar-title { 
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            font-style: italic;
            font-size: 1.5rem;
        }
        
        .fc .fc-button-primary { 
            background-color: #4f46e5;
            border-color: #4f46e5;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 8px 12px;
        }
        
        .fc .fc-button-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        
        /* Estilos de la Agenda Lateral */
        .agenda-container { max-height: 700px; overflow-y: auto; }
        .agenda-item { border-left: 4px solid #e2e8f0; transition: all 0.3s; }
        .agenda-item:hover { background-color: #f8fafc; transform: translateX(5px); }
    </style>

    <div class="bg-gray-50 mx-auto max-w-[1600px]" x-data="calendarApp()">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
                {{-- Header Superior --}}
                <div class="border-b p-3 border-gray-100 flex items-center justify-between bg-white">
                    @if(in_array(auth()->user()->role->nombre, ['Super_admin', 'Administrador_Seguridad']))
                        <button @click="openCreateModal()" class=" px-5 py-2.5 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 text-xs font-black uppercase tracking-widest transition shadow-lg shadow-indigo-200">
                            Nuevo Aviso / Reserva
                        </button>
                    @endif
                </div>

                <div class="">
                    {{-- Calendario Principal --}}
                    <section class="lg:col-span-9 p-4 bg-white">
                        <div id="calendar" class="p-2"></div>
                    </section>
                </div>
            </div>
        </div>
        {{--  MODALES   --}}
        @include('calendario.modal', ['modalKey' => 'add', 'title' => 'Nuevo evento', 'partial' => 'calendario.create'])
    </div>

    <script src="{{ asset('js/fullCalendar.js') }}"></script>

    <script>
    window.calendarApp = function() {
        return {
            modals: {
                add: {
                    open: false,
                    showNewLabel: false,
                    form: {
                        titulo: '',
                        fecha_inicio: '',
                        fecha_fin: '',
                        es_dia_completo: false,
                        es_publico: false,
                        etiqueta: '',
                        ubicacion: '',
                        descripcion: '',
                        color_etiqueta: '#4f46e5'
                    },
                    newLabel: { titulo: '', color: '#4f46e5' }
                }
            },
            labels: [
                { etiqueta: 'Pago', color_etiqueta: '#3b82f6' },
                { etiqueta: 'Mantenimiento', color_etiqueta: '#ef4444' }
            ],
            errors: { general: null },
            openCreateModal() {
                console.log("Abriendo modal...");
                this.modals.add.open = true;
            },
            selectExistingLabel(key, lbl) {
                this.modals[key].form.etiqueta = lbl.etiqueta;
                this.modals[key].form.color_etiqueta = lbl.color_etiqueta;
            },
            colorTaken(color, titulo) {
                const text = (titulo || '').trim().toLowerCase();
                return this.labels.some((lbl) =>
                    lbl.color_etiqueta?.toLowerCase() === (color || '').toLowerCase() &&
                    lbl.etiqueta?.toLowerCase() !== text
                );
            },
            canPushNewLabel(key) {
                const modal = this.modals[key];
                if (!modal) return false;
                const titulo = (modal.newLabel.titulo || '').trim();
                const color = (modal.newLabel.color || '').trim();
                return titulo.length > 1 && color.length > 0 && !this.colorTaken(color, titulo);
            },
            pushNewLabel(key) {
                if (!this.canPushNewLabel(key)) return;
                const modal = this.modals[key];
                const etiqueta = modal.newLabel.titulo.trim();
                const color_etiqueta = modal.newLabel.color;
                this.labels.push({ etiqueta, color_etiqueta });
                this.selectExistingLabel(key, { etiqueta, color_etiqueta });
                modal.newLabel = { titulo: '', color: '#4f46e5' };
                modal.showNewLabel = false;
            },
            async submitCreate() {
                this.errors.general = null;
                try {
                    // Asegurar que es_publico sea booleano
                    const formData = {
                        ...this.modals.add.form,
                        es_publico: Boolean(this.modals.add.form.es_publico),
                        es_dia_completo: Boolean(this.modals.add.form.es_dia_completo),
                    };

                    const response = await fetch('/api/eventos', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify(formData)
                    });

                    const data = await response.json();
                    if (!response.ok) {
                        this.errors.general = data.error || 'No se pudo guardar el evento';
                        console.error('Error response:', data);
                        return;
                    }

                    this.modals.add.open = false;
                    // Limpiar formulario
                    this.modals.add.form = {
                        titulo: '',
                        fecha_inicio: '',
                        fecha_fin: '',
                        es_dia_completo: false,
                        es_publico: false,
                        etiqueta: '',
                        ubicacion: '',
                        descripcion: '',
                        color_etiqueta: '#4f46e5'
                    };
                    window.location.reload();
                } catch (e) {
                    this.errors.general = 'Error de red al guardar el evento: ' + e.message;
                    console.error('Exception:', e);
                }
            }
        }
    }
</script>
</x-app-layout>
