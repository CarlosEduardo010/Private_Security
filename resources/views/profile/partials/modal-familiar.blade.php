{{-- Modal Genérico para ver QRs --}}
<div x-data="{ open: false, url: '', title: '' }" 
     @open-modal-qr.window="open = true; url = $event.detail.url; title = $event.detail.title"
     x-show="open" x-cloak
     class="fixed inset-0 z-[9999] bg-black/80 flex items-center justify-center p-4">
    
    <div class="bg-white rounded-3xl p-8 max-w-xs w-full text-center space-y-4">
        <h3 class="font-black text-gray-800 uppercase italic text-sm" x-text="title"></h3>
        
        <div class="bg-indigo-50 p-4 rounded-2xl inline-block border border-indigo-100">
            {{-- Generación dinámica de QR con la API de Google o QRServer para evitar conflictos de Blade --}}
            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + url" 
                 class="w-40 h-40 mx-auto rounded-lg shadow-sm">
        </div>

        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest" x-text="url"></p>
        
        <button @click="open = false" class="w-full py-3 bg-gray-100 text-gray-500 rounded-xl font-black text-[10px] uppercase">
            Cerrar
        </button>
    </div>
</div>