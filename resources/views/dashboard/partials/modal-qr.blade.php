<template x-teleport="body">
    <div x-show="openModalQR" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black opacity-75" @click="detenerEscaneo()"></div>
            <div class="bg-white rounded-3xl overflow-hidden shadow-2xl z-10 w-full max-w-md p-6 border-b-8 border-purple-600">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-black uppercase italic text-gray-800">Escanear Acceso QR</h3>
                    <button @click="detenerEscaneo()" class="text-gray-400 hover:text-red-500 transition-colors">
                        <i class="fas fa-times-circle text-xl"></i>
                    </button>
                </div>

                <div id="reader" class="w-full bg-gray-50 rounded-2xl overflow-hidden border-2 border-dashed border-gray-200"></div>

                <p class="mt-4 text-[10px] font-bold text-gray-500 text-center uppercase tracking-widest">
                    Apunta la cámara al código QR de la invitación o del residente
                </p>
            </div>
        </div>
    </div>
</template>
