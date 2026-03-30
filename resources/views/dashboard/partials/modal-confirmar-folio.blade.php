<template x-teleport="body">
    <div x-show="openModalQRFolio" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black opacity-75" @click="openModalQRFolio = false"></div>
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl z-10 w-full max-w-md p-6">
                <h3 class="text-lg font-black uppercase italic text-gray-800 mb-4">Validar Folio de Acceso</h3>

                <input type="text" x-model="qrFolio" class="w-full rounded-xl border-gray-200 bg-gray-50 p-4 text-center font-black text-indigo-600 mb-6 focus:ring-indigo-500 uppercase" placeholder="Ingresa el folio manual">

                <div class="flex justify-end gap-3">
                    <button type="button" @click="openModalQRFolio = false" class="text-xs font-black text-gray-400 uppercase">Cancelar</button>
                    <button type="button" @click="if(qrFolio){ const sep = qrRedirectUrl.includes('?') ? '&' : '?'; window.location.href = `${qrRedirectUrl}${sep}folio=${encodeURIComponent(qrFolio)}`; }" class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-black text-xs uppercase shadow-md shadow-indigo-100">
                        Continuar registro
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
