<nav x-data="{ open: false }" class="bg-white border-r border-gray-100 min-h-screen w-64 hidden sm:block shadow-sm">
    <div class="flex flex-col h-full">
        <div class="h-16 flex items-center px-6 border-b border-gray-50">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <x-application-logo class="block h-8 w-auto fill-current text-indigo-600" />
                <span class="font-black text-lg text-gray-800 tracking-tight">SIRESE</span>
            </a>
        </div>

        <div class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <p class="px-2 text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 flex items-center">
                <i class="fas fa-th-large mr-2 text-[9px]"></i> Menu Principal
            </p>
            
            {{-- Dashboard --}}
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <x-icon-dashboard class="mr-3 {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-400' }}" /> 
                <span class="font-bold text-sm">{{ __('Dashboard') }}</span>
            </x-nav-link>

            {{-- Peatones y Vehículos por Rol --}}
            @if(Auth::user()->role && in_array(Auth::user()->role->nombre, ['Super_admin', 'Administrador_Seguridad','Guardia_de_Acceso', 'Operador_Monitoreo', 'Auditor']))
                <x-nav-link :href="route('visitas.index')" :active="request()->routeIs('visitas.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('visitas.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-walking-round class="mr-3 {{ request()->routeIs('visitas.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                    <span class="font-bold text-sm">{{ __('Peatones') }}</span>
                </x-nav-link>

                <x-nav-link :href="route('vehiculos.index')" :active="request()->routeIs('vehiculos.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('vehiculos.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-bus class="mr-3 {{ request()->routeIs('vehiculos.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                    <span class="font-bold text-sm">{{ __('Vehículos') }}</span>
                </x-nav-link>
            @endif
            
            {{-- Calendario --}}
            <x-nav-link :href="route('calendar.index')" :active="request()->routeIs('calendar.index')" 
                class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('calendar.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <x-icon-calendar class="mr-3 {{ request()->routeIs('calendar.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                <span class="font-bold text-sm">{{ __('Calendario') }}</span>
            </x-nav-link>

            {{-- GESTIÓN Y SERVICIOS --}}
            @if(Auth::user()->role && in_array(Auth::user()->role->nombre, ['Super_admin', 'Administrador_Seguridad', 'Inquilino']))
                <p class="px-2 text-[10px] font-black text-gray-400 uppercase tracking-widest mt-8 mb-4 flex items-center">
                    <i class="fas fa-wallet mr-2 text-[9px]"></i> Gestión y Servicios
                </p>

                <x-nav-link :href="route('areas_comunes_reservaciones.index')" :active="request()->routeIs('areas_comunes_reservaciones.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('areas_comunes_reservaciones.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-people-nearby class="mr-3 {{ request()->routeIs('areas_comunes_reservaciones.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                    <span class="font-bold text-sm">Areas comunes</span>
                </x-nav-link>

                <x-nav-link :href="route('pagos.index')" :active="request()->routeIs('pagos.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('pagos.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-money class="mr-3 {{ request()->routeIs('pagos.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                    <span class="font-bold text-sm">Pagos</span>
                </x-nav-link>
            @endif

            {{-- ADMINISTRACIÓN --}}
            @if(Auth::user()->role && in_array(Auth::user()->role->nombre, ['Super_admin', 'Administrador_Seguridad']))
                <p class="px-2 text-[10px] font-black text-gray-400 uppercase tracking-widest mt-8 mb-4 flex items-center">
                    <i class="fas fa-tools mr-2 text-[9px]"></i> Administracion
                </p>
                
                {{-- Menú Desplegable Catálogos --}}
                <div x-data="{ openCatalogos: {{ request()->routeIs('catalogos.*') ? 'true' : 'false' }} }">
                    <button type="button" @click="openCatalogos = !openCatalogos"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ request()->routeIs('catalogos.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="flex items-center">
                            <x-icon-notebook-bookmark class="mr-3 {{ request()->routeIs('catalogos.*') ? 'text-indigo-600' : 'text-gray-400' }}" />
                            <span class="font-bold text-sm tracking-tight">{{ __('Catalogos') }}</span>
                        </span>
                        <span class="flex items-center">
                            <x-icon-alt-arrow-right x-show="!openCatalogos" class="w-4 h-4 text-gray-400" />
                            <x-icon-alt-arrow-down x-show="openCatalogos" class="w-4 h-4 text-indigo-500" />
                        </span>
                    </button>

                    <ul x-show="openCatalogos" x-cloak class="mt-1 ml-4 border-l-2 border-indigo-100 space-y-1">
                        <li>
                            <a href="{{ route('catalogos.empresas.index') }}" class="ml-3 flex items-center pl-6 pr-3 py-2 rounded-r-xl text-xs font-bold transition-all {{ request()->routeIs('catalogos.empresas.index') ? 'text-indigo-700 bg-indigo-50/50' : 'text-gray-500 hover:text-indigo-600' }}">
                                <x-icon-buildings class="mr-3 w-4 h-4" /> Empresas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalogos.areas_destino.index') }}" class="ml-3 flex items-center pl-6 pr-3 py-2 rounded-r-xl text-xs font-bold transition-all {{ request()->routeIs('catalogos.areas_destino.index') ? 'text-indigo-700 bg-indigo-50/50' : 'text-gray-500 hover:text-indigo-600' }}">
                                <x-icon-home class="mr-3 w-4 h-4" /> Areas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalogos.motivos_visita.index') }}" class="ml-3 flex items-center pl-6 pr-3 py-2 rounded-r-xl text-xs font-bold transition-all {{ request()->routeIs('catalogos.motivos_visita.index') ? 'text-indigo-700 bg-indigo-50/50' : 'text-gray-500 hover:text-indigo-600' }}">
                                <x-icon-pen-2 class="mr-3 w-4 h-4" /> Motivos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalogos.tipos_identificacion.index') }}" class="ml-3 flex items-center pl-6 pr-3 py-2 rounded-r-xl text-xs font-bold transition-all {{ request()->routeIs('catalogos.tipos_identificacion.index') ? 'text-indigo-700 bg-indigo-50/50' : 'text-gray-500 hover:text-indigo-600' }}">
                                <x-icon-card-2 class="mr-3 w-4 h-4" /> Identificaciones
                            </a>
                        </li>
                    </ul>
                </div>

                <x-nav-link :href="route('control_accesos.puntos.index')" :active="request()->routeIs('control_accesos.puntos.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('control_accesos.puntos.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-map-point-wave class="mr-3 {{ request()->routeIs('control_accesos.puntos.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                    <span class="font-bold text-sm">Puntos de Control</span>
                </x-nav-link>

                <x-nav-link :href="route('control_accesos.turnos.index')" :active="request()->routeIs('control_accesos.turnos.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('control_accesos.turnos.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-clock-circle class="mr-3 {{ request()->routeIs('control_accesos.turnos.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                    <span class="font-bold text-sm">Horarios/Turnos</span>
                </x-nav-link>

                <x-nav-link :href="route('audit_logs.index')" :active="request()->routeIs('audit_logs.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('audit_logs.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-notebook class="mr-3 {{ request()->routeIs('audit_logs.index') ? 'text-indigo-600' : 'text-gray-400' }}" /> 
                    <span class="font-bold text-sm">Bitacora</span>
                </x-nav-link>

                <p class="px-2 text-[10px] font-black text-gray-400 uppercase tracking-widest mt-8 mb-4 flex items-center">
                    <i class="fas fa-shield-alt mr-2 text-[9px]"></i> Seguridad
                </p>

                <x-nav-link :href="route('incidentes.index')" :active="request()->routeIs('incidentes.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('incidentes.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-shield-warning class="mr-3 {{ request()->routeIs('incidentes.index') ? 'text-indigo-600' : 'text-gray-400' }}" /> 
                    <span class="font-bold text-sm">Incidentes</span>
                </x-nav-link>

                <x-nav-link :href="route('bloqueos.index')" :active="request()->routeIs('bloqueos.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('bloqueos.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-shield-cross class="mr-3 {{ request()->routeIs('bloqueos.index') ? 'text-indigo-600' : 'text-gray-400' }}" />
                    <span class="font-bold text-sm">Bloqueos</span>
                </x-nav-link>

                {{-- Menú Desplegable Alertas Críticas --}}
                <div x-data="{ openAlertas: {{ request()->routeIs('alertas.*') ? 'true' : 'false' }} }">
                    <button type="button" @click="openAlertas = !openAlertas"
                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl transition-all {{ request()->routeIs('alertas.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="flex items-center">
                            <x-icon-danger-circle class="mr-3 {{ request()->routeIs('alertas.*') ? 'text-indigo-600' : 'text-gray-400' }}" />
                            <span class="font-bold text-sm tracking-tight">Alertas Criticas</span>
                        </span>
                        <span class="flex items-center">
                            <x-icon-alt-arrow-right x-show="!openAlertas" class="w-4 h-4 text-gray-400" />
                            <x-icon-alt-arrow-down x-show="openAlertas" class="w-4 h-4 text-indigo-500" />
                        </span>
                    </button>

                    <ul x-show="openAlertas" x-cloak class="mt-1 ml-4 border-l-2 border-indigo-100 space-y-1">
                        <li>
                            <a href="{{ route('alertas.index') }}" class="ml-3 flex items-center pl-6 pr-3 py-2 rounded-r-xl text-xs font-bold transition-all {{ request()->routeIs('alertas.index') ? 'text-indigo-700 bg-indigo-50/50' : 'text-gray-500 hover:text-indigo-600' }}">
                                Alertas Bloqueos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('alertas.visitas.index') }}" class="ml-3 flex items-center pl-6 pr-3 py-2 rounded-r-xl text-xs font-bold transition-all {{ request()->routeIs('alertas.visitas.index') ? 'text-indigo-700 bg-indigo-50/50' : 'text-gray-500 hover:text-indigo-600' }}">
                                Visitas Excedidas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('alertas.vehiculo.index') }}" class="ml-3 flex items-center pl-6 pr-3 py-2 rounded-r-xl text-xs font-bold transition-all {{ request()->routeIs('alertas.vehiculo.index') ? 'text-indigo-700 bg-indigo-50/50' : 'text-gray-500 hover:text-indigo-600' }}">
                                Acceso Vehicular Excedido
                            </a>
                        </li>
                    </ul>
                </div>
            @endif

            {{-- Gestión Usuarios y Comunicación (Super Admin) --}}
            @if(Auth::user()->role && Auth::user()->role->nombre === 'Super_admin')
                <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all border-t border-gray-50 mt-8 pt-4 {{ request()->routeIs('usuarios.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-users-group-rounded class="mr-3 {{ request()->routeIs('usuarios.index') ? 'text-indigo-600' : 'text-gray-400' }}" /> 
                    <span class="font-bold text-sm">Gestion Usuarios</span>
                </x-nav-link>

                <p class="px-2 text-[10px] font-black text-gray-400 uppercase tracking-widest mt-8 mb-4 flex items-center">
                    <i class="fas fa-bullhorn mr-2"></i> Comunicación
                </p>

                <x-nav-link :href="route('comunicados.index')" :active="request()->routeIs('comunicados.index')" 
                    class="w-full flex items-center px-3 py-2 rounded-xl transition-all {{ request()->routeIs('comunicados.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon-mesague class="mr-3 {{ request()->routeIs('comunicados.index') ? 'text-indigo-600' : 'text-gray-400' }}" /> 
                    <span class="font-bold text-sm">Enviar Comunicado</span>
                </x-nav-link>
            @endif
        </div>
    </div>
</nav>