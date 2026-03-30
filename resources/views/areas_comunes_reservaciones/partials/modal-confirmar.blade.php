<div x-show="showModal" x-cloak class="fixed inset-0 z-[9999] bg-black/40 flex items-center justify-center p-4">
    <div @click.away="showModal = false" class="w-full max-w-xl bg-white rounded-2xl shadow-xl overflow-hidden ring-1 ring-slate-200">
        <div class="h-2 w-full bg-indigo-600"></div>
        <div class="p-5 space-y-4">
            <h3 class="text-lg font-bold text-slate-800 uppercase italic">Confirmar Reservación</h3>
            
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                <p class="text-[10px] font-black text-indigo-500 uppercase mb-1">Horario Seleccionado</p>
                <p class="font-bold text-sm" x-text="new Date(datos.start).toLocaleString()"></p>
                <p class="text-xs text-slate-400 font-bold">Hasta: <span x-text="new Date(datos.end).toLocaleString()"></span></p>
            </div>

            <form @submit.prevent="submitReserva(datos)" class="space-y-4">
                <select name="punto_acceso_id" class="w-full rounded-xl border-slate-200 text-sm font-bold">
                    <option value="">Sin punto específico</option>
                    <template x-for="p in puntos" :key="p.id">
                        <option :value="p.id" x-text="p.nombre"></option>
                    </template>
                </select>

                <div class="flex gap-3 pt-4">
                    <button type="button" @click="showModal = false" class="flex-1 py-2.5 bg-slate-100 text-slate-500 rounded-xl text-[10px] font-black uppercase">Cancelar</button>
                    <button type="submit" class="flex-1 py-2.5 bg-indigo-600 text-white rounded-xl text-[10px] font-black uppercase shadow-lg hover:bg-indigo-700 transition">Confirmar Reserva</button>
                </div>
            </form>
        </div>
    </div>
</div>