<x-app-layout>
    {{-- Librerías de FullCalendar --}}
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    
    <style>
        #calendar-reservaciones { 
            min-height: 500px;
            max-height: 700px;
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
        .fc-day-past { background-color: #f8fafc !important; cursor: not-allowed !important; }
        .fc-day-today { background-color: #eff6ff !important; border: 2px solid #3b82f6 !important; }
        .fc .fc-highlight { background: rgba(52, 211, 153, 0.3) !important; } /* Verde selección */
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Reservación de Áreas Comunes</h2>
    </x-slot>

    <div class="mx-auto sm:px-6 lg:px-8 py-6" x-data="reservacionesApp()">
        
        {{-- Listado de Áreas --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3" x-show="!showCalendar">
            <template x-for="a in areas" :key="a.id">
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:shadow-md transition cursor-pointer" @click="initCalendar(a)">
                    <img :src="a.foto_url || '/img/placeholder-area.jpg'" class="h-48 w-full object-cover" style="width:100%; height:200px; object-fit:cover;"/>
                    <div class="p-6 text-center">
                        <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-2 py-1 rounded" x-text="a.tipo"></span>
                        <h5 class="mt-3 text-xl font-bold text-gray-900" x-text="a.nombre"></h5>
                        <p class="mt-2 text-sm text-gray-500 italic">Haz clic para ver disponibilidad</p>
                        <button class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold uppercase">Ver Calendario</button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Contenedor del Calendario --}}
        <div x-show="showCalendar" x-cloak x-transition class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <div class="flex items-center gap-4">
                    <button @click="showCalendar = false" class="p-2 hover:bg-white rounded-full transition">
                        <i class="fas fa-arrow-left text-gray-600"></i> Volver
                    </button>
                    <div>
                        <h3 class="text-xl font-black text-gray-800 uppercase italic" x-text="selectedArea?.nombre"></h3>
                        <p class="text-xs text-gray-500 font-bold" x-text="(selectedArea?.renta?.tipo || selectedArea?.tipo_renta) === 'hora' ? 'Selecciona las horas para reservar' : 'Selecciona un día disponible'"></p>
                    </div>
                </div>
                <div class="flex gap-4 text-[10px] font-bold uppercase">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 bg-red rounded-full"></span> Ocupado</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 bg-green rounded-full"></span> Tu selección</span>
                </div>
            </div>

            <div class="p-6">
                <div id="calendar-reservaciones"></div>
            </div>
        </div>

        @include('areas_comunes_reservaciones.partials.modal-confirmar')
    </div>

    <script>
    window.reservacionesApp = function() {
        return {
            showCalendar: false,
            showModal: false,
            areas: @js($areasComunes),
            puntos: @js($puntosAcceso),
            selectedArea: null,
            calendar: null,
            datos: { start: '', end: '', area_id: null },

            initCalendar(area) {
                this.selectedArea = area;
                this.showCalendar = true;

                this.$nextTick(() => {
                    const calendarEl = document.getElementById('calendar-reservaciones');
                    if (this.calendar) this.calendar.destroy();

                    this.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        locale: 'es',
                        selectable: true,
                        headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
                        
                        // Bloqueo de días pasados
                        selectAllow: (selectInfo) => {
                            let today = new Date();
                            today.setHours(0,0,0,0);
                            return selectInfo.start >= today;
                        },

                        events: {
                            url: `{{ url('/reservaciones/area') }}/${area.id}`,
                            method: 'GET',
                            failure: function() {
                                console.error('Error al cargar los eventos de esta área');
                            }
                        },

                        // Lógica de clic
                        dateClick: (info) => {
                            let today = new Date();
                            today.setHours(0,0,0,0);
                            if (info.date < today) return;

                            if ((this.selectedArea?.renta?.tipo || this.selectedArea?.tipo_renta) === 'hora') {
                                this.calendar.changeView('timeGridDay', info.dateStr);
                            } else {
                                this.openConfirmarReserva({
                                    startStr: info.dateStr + 'T00:00:00',
                                    endStr: info.dateStr + 'T23:59:59',
                                    area_id: this.selectedArea.id
                                });
                            }
                        },

                        // Selección en vista de horas
                        select: (info) => {
                            if (this.calendar.view.type === 'timeGridDay') {
                                this.openConfirmarReserva(info);
                            }
                        }
                    });
                    this.calendar.render();
                });
            },

            openConfirmarReserva(info) {
                this.datos = {
                    start: info.startStr,
                    end: info.endStr,
                    area_id: this.selectedArea.id
                };
                this.showModal = true;
            },

            async submitReserva(datos) {
                try {
                    const response = await fetch('{{ route('areas_comunes_reservaciones.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            area_id: datos.area_id,
                            fecha_inicio: datos.start,
                            fecha_fin: datos.end,
                            punto_acceso_id: document.querySelector('select[name="punto_acceso_id"]')?.value || null,
                            estado: 'PENDIENTE'
                        })
                    });

                    const result = await response.json();
                    if (response.ok) {
                        alert('¡Reservación solicitada con éxito!');
                        location.reload();
                    } else {
                        alert('Error: ' + (result.message || 'Horario ocupado'));
                    }
                } catch (error) {
                    alert('Error de conexión');
                }
            }
        }
    }
    </script>
</x-app-layout>
