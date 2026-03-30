<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Operativo') }}
        </h2>
    </x-slot>

    @php
        $isRecepcion = auth()->check() && auth()->user()->role && auth()->user()->role->nombre === 'Recepcion'|| auth()->check() && auth()->user()->role && auth()->user()->role->nombre === 'Inquilino';
        $peatonErrors = $errors->getBag('peaton');
        $vehiculoErrors = $errors->getBag('vehiculo');
    @endphp

    <div class="mx-auto sm:px-6 lg:px-8">
@if(Auth::user()->role && Auth::user()->role->nombre === 'Guardia_de_Acceso'|| Auth::user()->role && Auth::user()->role->nombre === 'Administrador_Seguridad' || Auth::user()->role && Auth::user()->role->nombre === 'Super_admin')

        @if ($peatonErrors->any() || $vehiculoErrors->any())
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3500)" x-show="show" x-transition
                 class="mb-4 bg-red-600 text-white rounded-lg shadow-lg p-4 border-l-8 border-red-800">
                <p class="font-black uppercase text-xs mb-1">Error al registrar</p>
                @foreach ($peatonErrors->all() as $error)
                    <p class="text-red-100 text-[11px] font-bold">{{ $error }}</p>
                @endforeach
                @foreach ($vehiculoErrors->all() as $error)
                    <p class="text-red-100 text-[11px] font-bold">{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <div class=" mb-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4">
            @if($alertasCriticas->count() > 0)             
                <div class="bg-red-600 text-white rounded-lg shadow-lg p-4 animate-pulse flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-3xl mr-4"></i>
                        <div>
                            <h3 class="font-bold uppercase text-xs">Alerta de Seguridad</h3>
                            <p class="text-sm font-medium">{{ $alertasCriticas->count() }} Intento(s) de acceso de sujetos bloqueados hoy.</p>
                        </div>
                    </div>
                    <a href="{{ route('alertas.index') }}" class="bg-white text-red-600 px-3 py-1 rounded text-xs font-bold uppercase hover:bg-gray-100">
                        Ver Detalles
                    </a>
                </div>
            @endif

            @if($permanenciaExcedida > 0)
                <div class="bg-orange-500 text-white rounded-lg shadow-lg p-4 border-l-8 border-orange-700 items-center justify-between flex">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-3xl"></i>
                        <div>
                            <h3 class="font-bold uppercase text-xs">Control de Permanencia</h3>
                            <p class="text-sm font-medium">{{ $permanenciaExcedida }} visita(s) han excedido el tiempo límite de estancia.</p>
                        </div>
                    </div>
                    <a href="{{ route('alertas.index', ['status' => 'ACTIVA', 'excedido' => 1]) }}" 
                       class="bg-orange-700 text-white px-3 py-1 rounded text-xs font-bold uppercase hover:bg-orange-800">
                        Revisar
                    </a>
                </div>
            @endif
        </div>
        @endif
    </div>

    <div class="" 
         x-data="{ 
            openModalVencidas: false, 
        listaVencidas: [],
        openModalPeaton: {{ $isRecepcion ? 'false' : ($peatonErrors->any() ? 'true' : 'false') }},
        openModalVehiculo: {{ $isRecepcion ? 'false' : ($vehiculoErrors->any() ? 'true' : 'false') }},
        openModalQR: false,
        openModalQRFolio: false,
        qrFolio: '',
        qrRedirectUrl: '',
        buscando: false,
        search: '',
        registrandoVehiculo: false,
        peatones: {{ $peatonesEnSitio }}, 
        vehiculos: {{ $vehiculosEnSitio }}, 
        entradas: {{ $entradasHoy }}, 
        recientes: {{ json_encode($recientes) }},
        existeEnDB: false,
        vehiculoExiste: false,
        conductorExiste: false,
        /* --- FUNCIONES DE LIMPIEZA --- */
resetPeaton() {
    this.form = { 
        tipo_identificacion_id: '', identificacion_folio: '', nombre: '', 
        apellidos: '', empresa_id: '', motivo_id: '', area_destino_id: '', 
        status: 'ACTIVA' 
    };
    this.estaBloqueado = false;
    this.motivoBloqueo = '';
    this.existeEnDB = false;
},

resetVehiculo() {
    this.formVehiculo = { 
        placa: '', marca: '', modelo: '', color: '', tipo_identificacion_id: '', 
        identificacion_folio: '', conductor_nombre: '', conductor_apellidos: '', 
        cajon_asignado: '', area_destino_id: '', motivo_id: '', empresa_id: '' 
    };
    this.estaBloqueadoVehiculo = false;
    this.motivoBloqueoVehiculo = '';
    this.vehiculoExiste = false;
    this.conductorExiste = false;
},
        
        /* --- VARIABLES DE SEGURIDAD (GLOBALES) --- */
        estaBloqueado: false,
        motivoBloqueo: '',
        estaBloqueadoVehiculo: false,
        motivoBloqueoVehiculo: '',

        /* --- FORMULARIOS --- */
        form: {
            tipo_identificacion_id: '',
            identificacion_folio: '',
            nombre: '',
            apellidos: '',
            empresa_id: '',
            motivo_id: '',
            area_destino_id: '',
            punto_acceso_id: '',
            status: 'ACTIVA'
        },

        formVehiculo: {
            placa: '',
            marca: '',
            modelo: '',
            color: '',
            tipo_identificacion_id: '',
            identificacion_folio: '',
            conductor_nombre: '',
            conductor_apellidos: '',
            cajon_asignado: '',
            area_destino_id: '',
            motivo_id: '',
            empresa_id: '',
            punto_acceso_id: ''
        },
        /* --- FUNCIONES DE LIMPIEZA --- */
        resetPeaton() {
            this.form = { 
                tipo_identificacion_id: '', identificacion_folio: '', nombre: '', 
                apellidos: '', empresa_id: '', motivo_id: '', area_destino_id: '', 
                punto_acceso_id: '',
                status: 'ACTIVA' 
            };
            this.estaBloqueado = false;
            this.motivoBloqueo = '';
            this.existeEnDB = false;
        },

        resetVehiculo() {
            this.formVehiculo = { 
                placa: '', marca: '', modelo: '', color: '', tipo_identificacion_id: '', 
                identificacion_folio: '', conductor_nombre: '', conductor_apellidos: '', 
                cajon_asignado: '', area_destino_id: '', motivo_id: '', empresa_id: '',
                punto_acceso_id: ''
            };
            this.estaBloqueadoVehiculo = false;
            this.motivoBloqueoVehiculo = '';
            this.vehiculoExiste = false;
            this.conductorExiste = false;
        },

            async buscarPersona(folioManual = null) {
    let folio = folioManual || (this.openModalVehiculo ? this.formVehiculo.identificacion_folio : this.form.identificacion_folio);

    if (!folio || folio.length < 3) return;
    this.buscando = true;
    this.estaBloqueado = false;
    this.estaBloqueadoVehiculo = false;
    this.motivoBloqueo = '';
    this.motivoBloqueoVehiculo = '';

    try {
        let response = await fetch(`/api/personas/buscar/${encodeURIComponent(folio)}`);
        let data = await response.json();

        // Soporta ambos formatos de respuesta:
        // 1) { persona, bloqueado, motivo_bloqueo }
        // 2) persona directo (ruta legacy)
        const persona = data?.persona ?? (data && data.id ? data : null);
        const bloqueado = !!data?.bloqueado;
        const motivo = data?.motivo_bloqueo ?? '';

        if (bloqueado) {
            this.estaBloqueado = true;
            this.motivoBloqueo = motivo;

            if (this.openModalVehiculo) {
                this.estaBloqueadoVehiculo = true;
                this.motivoBloqueoVehiculo = motivo;
                this.formVehiculo.conductor_nombre = 'ACCESO RESTRINGIDO';
                this.formVehiculo.conductor_apellidos = '';
                this.conductorExiste = false;
            } else {
                this.form.nombre = 'ACCESO RESTRINGIDO';
                this.form.apellidos = '';
                this.existeEnDB = false;
            }
            return;
        }

        if (this.openModalVehiculo) {
            if (persona) {
                this.formVehiculo.conductor_nombre = persona.nombre ?? '';
                this.formVehiculo.conductor_apellidos = persona.apellidos ?? '';
                this.formVehiculo.tipo_identificacion_id = persona.tipo_identificacion_id ?? '';
                this.conductorExiste = true;
            } else {
                this.formVehiculo.conductor_nombre = '';
                this.formVehiculo.conductor_apellidos = '';
                this.formVehiculo.tipo_identificacion_id = '';
                this.conductorExiste = false;
            }
        } else {
            if (persona) {
                this.form.nombre = persona.nombre ?? '';
                this.form.apellidos = persona.apellidos ?? '';
                this.form.tipo_identificacion_id = persona.tipo_identificacion_id ?? '';
                this.form.empresa_id = persona.empresa_id ?? this.form.empresa_id;
                this.existeEnDB = true;
            } else {
                this.form.nombre = '';
                this.form.apellidos = '';
                this.form.tipo_identificacion_id = '';
                this.existeEnDB = false;
            }
        }
    } catch (e) { console.error('Error:', e); }
    finally { this.buscando = false; }
},

            async buscarVehiculo() {
    if (this.formVehiculo.placa.length < 3) 
        return;
    this.buscando = true;
    this.estaBloqueadoVehiculo = false; // Resetear alerta

    try {
        let response = await fetch(`/api/vehiculos/buscar/${this.formVehiculo.placa}`);
        let data = await response.json();
        
        if (data.bloqueado) {
            this.estaBloqueadoVehiculo = true;
            this.motivoBloqueoVehiculo = data.motivo_bloqueo;
            this.formVehiculo.marca = 'UNIDAD BLOQUEADA';
            this.formVehiculo.modelo = 'RESTRINGIDO';
            this.vehiculoExiste = true;
            return;
        }

        if (data.acceso && data.acceso.vehiculo) {
            let v = data.acceso.vehiculo;
            this.formVehiculo.marca = v.marca;
            this.formVehiculo.modelo = v.modelo;
            this.formVehiculo.color = v.color;
            this.formVehiculo.empresa_id = v.empresa_id;
            this.vehiculoExiste = true;
        } else {
            this.vehiculoExiste = false;
            this.formVehiculo.marca = '';
            this.formVehiculo.modelo = '';
        }
    } catch (e) { console.error(e); }
    finally { this.buscando = false; }
},
/* --- REGISTRO VEHICULAR (FETCH) --- */
            async submitFormVehiculo() {
                if(this.estaBloqueadoVehiculo) {
                    alert('Acceso prohibido para esta unidad');
                    return;
                }
                this.registrandoVehiculo = true;
                try {
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('input[name=_token]').value);
                    // Mapeo dinámico de datos
                    Object.keys(this.formVehiculo).forEach(key => {
                        formData.append(key, this.formVehiculo[key] || '');
                    });

                    const response = await fetch('{{ route('vehiculos.store') }}', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: formData
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        this.openModalVehiculo = false;
                        this.formVehiculo = { placa: '', marca: '', modelo: '', color: '', tipo_identificacion_id: '', identificacion_folio: '', conductor_nombre: '', conductor_apellidos: '', cajon_asignado: '', area_destino_id: '', motivo_id: '', empresa_id: null, punto_acceso_id: '' };
                        await this.refreshDashboard();
                    } else {
                        alert('Error: ' + (data.message || 'Error al guardar'));
                    }
                } catch (e) { alert('Error de conexión'); }
                finally { this.registrandoVehiculo = false; }
            },

            html5QrCode: null,

            async iniciarEscaneo() {
                this.openModalQR = true;
                this.$nextTick(() => {
                    this.html5QrCode = new Html5Qrcode('reader');
                    const config = { fps: 10, qrbox: { width: 250, height: 250 } };
                    this.html5QrCode.start({ facingMode: 'environment' }, config, (decodedText) => { this.procesarQR(decodedText); })
                    .catch(err => { console.error(err); });
                });
            },

            async procesarQR(codigo) {
    this.detenerEscaneo();
    
    // Si el código empieza con los prefijos de residente/familiar
    if (codigo.startsWith('INQ-') || codigo.startsWith('FAM-')) {
        // Redirigir directamente a una ruta de activación que procese residentes
        window.location.href = `/visitas/activar/${encodeURIComponent(codigo)}`;
        return;
    }

    // Lógica original para visitas programadas (URLs)
    this.qrRedirectUrl = codigo;
    this.qrFolio = '';
    this.openModalQRFolio = true;
},

            detenerEscaneo() {
                if (this.html5QrCode) {
                    this.html5QrCode.stop().then(() => { this.openModalQR = false; });
                } else { this.openModalQR = false; }
            },

            async registrarSalida(acceso) {
                if (!confirm('¿Registrar salida?')) return;
                const realId = acceso.id.replace(/^(V-|AV-)/, '');
                let url = acceso.tipo === 'VEHICULAR' ? `/vehiculos/${realId}/salida` : `/visitas/${realId}/salida`;
                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });
                    const data = await response.json();
                    if (data.success) { await this.refreshDashboard(); }
                } catch (e) { console.error(e); }
            },

            async refreshDashboard() {
                try {
                    let url = '{{ route('dashboard.api') }}' + (this.search ? '?search=' + encodeURIComponent(this.search) : '');
                    let response = await fetch(url);
                    let data = await response.json();
                    this.peatones = data.peatonesEnSitio;
                    this.vehiculos = data.vehiculosEnSitio;
                    this.entradas = data.entradasHoy;
                    this.recientes = data.recientes;
                } catch (e) { }
            }
         }" 
         x-init="setInterval(() => refreshDashboard(), 30000)">
         <div class="mx-auto sm:px-6 lg:px-8 space-y-8 mb-12">
            
            <div class="grid grid-cols-3 md:grid-cols-3 gap-3">
                
                @if(Auth::user()->role && Auth::user()->role->nombre === 'Guardia_de_Acceso'|| Auth::user()->role && Auth::user()->role->nombre === 'Administrador_Seguridad' || Auth::user()->role && Auth::user()->role->nombre === 'Super_admin')
                
                <div class="bg-white p-3 rounded-lg shadow border-l-4 border-indigo-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Peatones en Sitio</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="peatones"></p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow border-l-4 border-green-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Vehículos en Sitio</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="vehiculos"></p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow border-l-4 border-orange-500">
                    <p class="text-sm font-medium text-gray-500 uppercase">Entradas Hoy</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="entradas"></p>
                </div>

                @endif

                <!-- Oculto para otros roles que no son Recepcion -->
                @if(Auth::user()->role && Auth::user()->role->nombre === 'Recepcion' || Auth::user()->role && Auth::user()->role->nombre === 'Inquilino')

                <div class="col-start-1 col-end-4 pr-3 pl-3">
                                <a href="{{ route('visitas.programadas.create') }}" 
                                class="flex items-center justify-center p-2 bg-purple-600 text-white rounded-lg shadow hover:bg-purple-700 transition">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                      Programar Visita
                    </a>
                </div>
                @endif
               
                <!-- Oculto para otros roles que no son Guardia_de_Acceso -->
                        @if(Auth::user()->role && Auth::user()->role->nombre === 'Guardia_de_Acceso'|| Auth::user()->role && Auth::user()->role->nombre === 'Administrador_Seguridad')
                    <div class="">
                            <button @click="iniciarEscaneo()" 
                                    class="flex items-center justify-center p-1 bg-purple-600 text-white rounded-lg shadow hover:bg-purple-700 transition">
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Registrar QR visita
                            </button>
                    </div>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-3 text-gray-900">
                    <div class="grid grid-cols-4 md:grid-cols-1 gap-3 ">
                        @if(Auth::user()->role && Auth::user()->role->nombre === 'Guardia_de_Acceso'|| Auth::user()->role && Auth::user()->role->nombre === 'Administrador_Seguridad')
                            <div class="col-end-4">
                            <button @click="openModalPeaton = true " 
                            class="flex items-center justify-center p-1 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        Registro Peatonal
                    </button>
                        </div>
                        <div class="col-end-6">
                    <button @click="openModalVehiculo = true" 
                            class="flex items-center justify-center p-1 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                        Registro Vehicular
                    </button>
                    </div>
                    @endif
                </div>
                 @if(Auth::user()->role && !in_array(Auth::user()->role->nombre, ['Recepcion', 'Inquilino']))

                    <h3 class="text-lg font-bold mb-4">Monitor de Actividad Reciente</h3>
                    <div class="grid grid-cols-3">
                        <div class="md:grid-cols-1">
                        <input class="w-full p-2 border border-gray-300 rounded-md" type="text" x-model="search" @input="refreshDashboard()" placeholder="busqueda por nombre">
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="text-left px-4 py-2 font-semibold">Folio</th>
                                    <th class="text-left px-4 py-2 font-semibold">Tipo</th>
                                    <th class="text-left px-4 py-2 font-semibold">Persona / Vehículo</th>
                                    <th class="text-left px-4 py-2 font-semibold">Área Destino</th>
                                    <th class="text-left px-4 py-2 font-semibold">Entrada</th>
                                    <th class="text-left px-4 py-2 font-semibold">Estatus</th>
                                  @if(Auth::user()->role && Auth::user()->role->nombre === 'Guardia_de_Acceso'|| Auth::user()->role && Auth::user()->role->nombre === 'Administrador_Seguridad')
                                    <th class="text-left px-4 py-2 font-semibold">Acciones</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <template x-for="acceso in recientes" :key="acceso.id">
                                    <tr class="border-t hover:bg-gray-50">
                                        <td class="px-4 py-2" x-text="acceso.folio"></td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 rounded-full font-bold" :class="acceso.tipo === 'VEHICULAR' ? 'bg-green-200 text-green-800' : 'bg-blue-200 text-blue-800'" 
                                                  class="px-2 py-1 rounded-full text-xs font-bold"
                                                  x-text="acceso.tipo"></span>
                                        </td>
                                        <td class="px-4 py-2">
                                            <template x-if="acceso.tipo === 'VEHICULAR'">
                                                <div>
                                                    <div class="font-bold" x-text="(acceso.persona?.nombre || 'N/A') + ' ' + (acceso.persona?.apellidos || '')"></div>
                                                    <div class="text-xs text-gray-500" x-text="acceso.persona?.empresa?.nombre || 'Sin Empresa'"></div>
                                                    <div class="text-xs text-gray-600" x-text="(acceso.vehiculo?.marca || 'N/A') + ' ' + (acceso.vehiculo?.modelo || '') + ' • ' + (acceso.vehiculo?.placa || 'N/A')"></div>
                                                </div>
                                            </template>
                                            <template x-if="acceso.tipo !== 'VEHICULAR'">
                                                <div>
                                                    <div class="font-bold" x-text="(acceso.persona?.nombre || 'N/A') + ' ' + (acceso.persona?.apellidos || '')"></div>
                                                    <div class="text-xs text-gray-500" x-text="acceso.persona?.empresa?.nombre || 'Sin Empresa'"></div>
                                                </div>
                                            </template>
                                        </td>
                                        <td class="px-4 py-2" x-text="acceso.area_destino?.nombre || 'N/A'"></td>
                                        <td class="px-4 py-3 text-sm">
                                                    <span x-text="new Date(acceso.fecha_hora_entrada).toLocaleString('es-MX', { 
                                                        day: '2-digit', 
                                                        month: '2-digit', 
                                                        year: 'numeric', 
                                                        hour: '2-digit', 
                                                        minute: '2-digit' 
                                                    })"></span>
                                                </td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 rounded-full font-bold" 
                                                  :class="{
                                                    'bg-green-100 text-green-800': acceso.status === 'ACTIVA',
                                                    'bg-red-100 text-red-800': acceso.status === 'INACTIVA',
                                                    'bg-yellow-100 text-yellow-800': acceso.status === 'PENDIENTE',
                                                    'bg-blue-100 text-blue-800': acceso.status === 'COMPLETADA',
                                                    'bg-gray-100 text-gray-800': !acceso.status
                                                  }"
                                                  x-text="acceso.status || 'N/A'"></span>
                                        </td>
                                @if(Auth::user()->role && Auth::user()->role->nombre === 'Guardia_de_Acceso'|| Auth::user()->role && Auth::user()->role->nombre === 'Administrador_Seguridad')
                                        <td>
                                            <template x-if="acceso.status === 'ACTIVA'">
                                            <button
                                                @click="registrarSalida(acceso)"
                                                class="px-2 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                                Registrar salida
                                            </button>
                                        </template>
                                        <template x-if="acceso.status === 'CERRADA'">
                                                <span class="text-sm text-gray-500">Salida registrada</span>
                                        </template>
                                        </td>
                                        @endif
                                    </tr>
                                </template>
                                <template x-if="recientes.length === 0">
                                    <tr>
                                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">No hay movimientos registrados hoy.</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    @endif
                    <!-- tabla para visitas programadas por recepcion -->
                    @if(auth()->check() && auth()->user()->role && auth()->user()->role->nombre === 'Recepcion' || auth()->check() && auth()->user()->role && auth()->user()->role->nombre === 'Inquilino')

                <div class="mt-8 bg-white shadow rounded-lg">
                    <div class="p-4 border-b font-bold text-gray-700">
                        Mis visitas programadas (últimos 30 días)
                    </div>

                    <!-- Desktop/tablet -->
                    <div class="hidden md:block">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 text-gray-600">
                                <tr>
                                    <th class="px-4 py-2 text-left">Visitante</th>
                                    <th class="px-4 py-2 text-left">Área</th>
                                    <th class="px-4 py-2 text-left">Estado</th>
                                    <th class="px-4 py-2 text-left">Vigencia</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($pendientes as $visita)
                                    <tr class="border-b">
                                        <td class="px-4 py-2">
                                            {{ $visita->persona->nombre }} {{ $visita->persona->apellidos }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $visita->areaDestino->nombre ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-2 font-semibold text-yellow-600">
                                            {{ $visita->status }}
                                        </td>
                                        <td class="px-4 py-2 text-xs">
                                            {{ $visita->valida_desde }} <br>
                                            {{ $visita->valida_hasta }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-gray-500">
                                            No tienes visitas programadas
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="md:hidden divide-y">
                        @forelse($pendientes as $visita)
                            <div class="p-4">
                                <div class="font-semibold text-gray-900">
                                    {{ $visita->persona->nombre }} {{ $visita->persona->apellidos }}
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    Área: {{ $visita->areaDestino->nombre ?? 'N/A' }}
                                </div>
                                <div class="text-xs text-yellow-600 font-semibold mt-1">
                                    Estado: {{ $visita->status }}
                                </div>
                                <div class="text-xs text-gray-600 mt-1">
                                    Vigencia: {{ $visita->valida_desde }} - {{ $visita->valida_hasta }}
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-gray-500">
                                No tienes visitas programadas
                            </div>
                        @endforelse
                    </div>
                    <div class="p-4">
                        {{ $pendientes->links() }}
                    </div>
                </div>

                @endif

                </div>
            </div>
        </div>
{{-- INCLUSIÓN DE TODOS LOS MODALES --}}
        @include('dashboard.partials.modal-peatonal')
        @include('dashboard.partials.modal-vehicular')
        @include('dashboard.partials.modal-qr')
        @include('dashboard.partials.modal-confirmar-folio')

    </div>

</x-app-layout>

