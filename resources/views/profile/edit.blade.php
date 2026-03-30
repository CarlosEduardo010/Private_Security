<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        {{-- SECCION 1: LLAVE DIGITAL (Tabla perfiles_usuario) --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-xl">
                <header>
                    <h2 class="text-lg font-medium text-gray-900 uppercase italic">
                        {{ __('Mi Llave Digital Permanente') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ __('Este codigo QR te permite acceso ilimitado al condominio.') }}
                    </p>
                </header>

                <div class="mt-6 flex flex-col items-center p-6 bg-indigo-50 rounded-2xl border border-indigo-100">
                    @if(Auth::user()->perfil && Auth::user()->perfil->qr)
                        <div class="bg-white p-4 rounded-xl shadow-md cursor-pointer" 
                             onclick="window.dispatchEvent(new CustomEvent('open-modal-qr', { detail: { url: '{{ Auth::user()->perfil->qr }}', title: 'Mi Acceso' } }))">
                            {!! QrCode::size(150)->generate(Auth::user()->perfil->qr) !!}
                        </div>
                        <p class="mt-4 text-[10px] font-black text-indigo-600 uppercase tracking-widest">Identificador: {{ Auth::user()->perfil->qr }}</p>
                    @else
                        <form action="{{ route('perfil.generarQR') }}" method="POST">
                            @csrf
                            <x-primary-button>{{ __('Generar mi QR de Residente') }}</x-primary-button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- SECCION 2: GESTION DE FAMILIARES (Tabla familiares) --}}
        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
            <div class="max-w-7xl">
                <header class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900 uppercase italic">{{ __('Miembros de la Familia') }}</h2>
                        <p class="mt-1 text-sm text-gray-600">{{ __('Registra a tus familiares para que tengan su propio acceso sin restricciones.') }}</p>
                    </div>
                    <button type="button" 
                            @click="$dispatch('open-modal-add-familiar')" 
                            class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase shadow-lg">
                        {{ __('+ Agregar') }}
                    </button>           
                </header>

                <div class="grid grid-cols-1 md:grid-cols-2
                  lg:grid-cols-3 gap-4">
                    @foreach(Auth::user()->familiares as $familiar)
    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
        <div class="flex items-center gap-3">
            <div class="bg-white p-2 rounded-lg border border-indigo-100 shrink-0">
                {!! QrCode::size(64)->generate($familiar->qr) !!}
            </div>
            <div>
                <h4 class="font-bold text-gray-800 uppercase text-xs italic">{{ $familiar->nombre }} {{ $familiar->apellido }}</h4>
                <p class="text-[9px] font-black text-indigo-500 uppercase tracking-tighter">ID: {{ $familiar->qr }}</p>
            </div>
        </div>

        <div class="flex gap-2">
            <button type="button"
                onclick="window.dispatchEvent(new CustomEvent('open-modal-qr', { detail: { url: '{{ $familiar->qr }}', title: 'Acceso de {{ $familiar->nombre }}' } }))"
                class="px-3 py-2 bg-white text-indigo-700 rounded-xl border border-indigo-100 hover:bg-indigo-600 hover:text-white transition-all shadow-sm text-xs font-bold">
                Ver QR
            </button>

            <form action="{{ route('familiares.destroy', $familiar->id) }}" method="POST" onsubmit="return confirm('¿Eliminar acceso?')">
                @csrf @method('DELETE')
                <button class="px-3 py-2 bg-white text-red-500 rounded-xl border border-red-100 hover:bg-red-500 hover:text-white transition-all shadow-sm text-xs font-bold">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
@endforeach
                </div>
            </div>
        </div>

    </div>
</div><div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>

        {{-- Modal para Registrar Nuevo Familiar --}}
<div id="modal-familiar"
     x-data="{ open: false }" 
     @open-modal-add-familiar.window="open = true" 
     x-show="open" 
     x-cloak
     class="fixed inset-0 z-[9999] bg-black/60 flex items-center justify-center p-4 backdrop-blur-sm">

    <div @click.away="open = false" 
         class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden transform transition-all">
        
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="font-black text-gray-800 uppercase italic text-sm tracking-tighter">
                <i class="fas fa-user-plus mr-2 text-indigo-500"></i> Registrar Familiar
            </h3>
            <button @click="open = false" class="text-gray-400 hover:text-red-500 transition-colors">
                <i class="fas fa-times-circle text-xl"></i>
            </button>
        </div>

        {{-- El action debe coincidir con la ruta definida en web.php --}}
        <form action="{{ route('familiares.store') }}" method="POST" class="p-8 space-y-5">
            @csrf
            
            <div class="space-y-1">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nombre(s)</label>
                <input type="text" name="nombre" required 
                       class="w-full border-gray-200 rounded-2xl text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50/50 p-3"
                       placeholder="Ej. Carlos Eduardo">
            </div>

            <div class="space-y-1">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Apellido(s)</label>
                <input type="text" name="apellido" required 
                       class="w-full border-gray-200 rounded-2xl text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50/50 p-3"
                       placeholder="Ej. Delgado Dominguez">
            </div>

            <div class="space-y-1">
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Telefono Móvil</label>
                <input type="text" name="telefono" 
                       class="w-full border-gray-200 rounded-2xl text-sm focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50/50 p-3"
                       placeholder="10 di­gitos">
            </div>

            <div class="pt-4 flex flex-col gap-3">
                <button type="submit" 
                        class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest shadow-xl shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition-all">
                    Guardar y Generar Acceso
                </button>
                <button type="button" @click="open = false" 
                        class="w-full py-3 bg-gray-50 text-gray-400 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:text-gray-600 transition-colors">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

    </div>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        console.log("SIRESE: Sistema de diagnÃ³stico activo.");

        // Funcion para abrir el modal manualmente
        window.abrirModalFamiliar = function() {
            // Buscamos el modal por su directiva de Alpine
            const modalElement = document.querySelector('[\\@open-modal-add-familiar\\.window]');
            
            if (modalElement) {
                console.log("Modal encontrado con Ã©xito.");
                if (window.Alpine) {
                    // Forzamos la variable interna de Alpine a true
                    Alpine.$data(modalElement).open = true;
                } else {
                    // Si Alpine falla, forzamos con CSS puro
                    modalElement.style.setProperty('display', 'flex', 'important');
                    modalElement.classList.remove('hidden');
                    console.warn("Alpine.js no responde. Forzado por CSS.");
                }
            } else {
                console.error("Error: El modal no existe en el HTML.");
            }
        };

        // Vinculamos el boton '+ Agregar' directamente si el dispatch falla
        const btnAgregar = document.querySelector('button[\\@click*="open-modal-add-familiar"]');
        if (btnAgregar) {
            btnAgregar.addEventListener('click', (e) => {
                console.log("Clic detectado en el botÃ³n Agregar.");
                window.abrirModalFamiliar();
            });
        }
    });

    // Funcion para descargar el QR como PNG
    async function descargarQR(data, title) {
        const imageUrl = `https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=${data}`;
        const response = await fetch(imageUrl);
        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        
        const a = document.createElement('a');
        a.href = url;
        a.download = `QR_Acceso_${title.replace(/\s+/g, '_')}.png`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
    }

    // Funcion para compartir usando la API nativa (WhatsApp, Messenger, etc)
    async function compartirQR(data, title) {
        const imageUrl = `https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=${data}`;
        
        if (navigator.share) {
            try {
                const response = await fetch(imageUrl);
                const blob = await response.blob();
                const file = new File([blob], 'QR_Acceso.png', { type: 'image/png' });

                await navigator.share({
                    title: 'Mi Llave Digital - SIRESE',
                    text: `Hola, aqui tienes el codigo de acceso para: ${title}`,
                    files: [file]
                });
            } catch (error) {
                console.log('Error al compartir:', error);
                // Fallback: Si falla el archivo, compartimos solo el link
                window.open(`https://wa.me/?text=Mi codigo de acceso SIRESE es: ${data}`);
            }
        } else {
            // Fallback para navegadores de escritorio
            window.open(`https://wa.me/?text=Mi codigo de acceso SIRESE es: ${data}`);
        }
    }
</script>
<div x-data="{ open: false, url: '', title: '' }" 
     @open-modal-qr.window="open = true; url = $event.detail.url; title = $event.detail.title"
     x-show="open" 
     x-cloak
     class="fixed inset-0 z-[10000] bg-black/80 flex items-center justify-center p-4 backdrop-blur-sm">
    
    <div @click.away="open = false" class="bg-white rounded-[40px] p-10 text-center space-y-6 shadow-2xl border-t-8 border-indigo-600"
    style="width:40%; height: 50%">
        <h3 class="font-black text-gray-800 uppercase italic text-sm tracking-tight" x-text="title"></h3>
        
        <div class="bg-indigo-50/50 p-6 rounded-[30px] inline-block border-2 border-indigo-100 shadow-inner">
            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' + encodeURIComponent(url)" 
                 class="w-44 h-44 mx-auto rounded-2xl shadow-lg border-4 border-white">
        </div>

        <div class="space-y-3">
            <button @click="compartirQR(url, title)" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-200 hover:bg-indigo-700 active:scale-95 transition-all">
                <i class="fab fa-whatsapp mr-2 text-sm"></i> Compartir Acceso
            </button>

            <button @click="descargarQR(url, title)" class="w-full py-4 bg-gray-50 text-gray-600 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-gray-100 transition-all">
                <i class="fas fa-download mr-2 text-sm"></i> Descargar Imagen
            </button>
            
            <button @click="open = false" class="text-[9px] font-black text-gray-400 uppercase tracking-widest pt-4 block w-full hover:text-indigo-600 transition-colors">Cerrar Ventana</button>
        </div>
    </div>
</div>
</x-app-layout>

