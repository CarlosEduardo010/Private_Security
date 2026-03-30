<div class="space-y-6">
    <div x-show="errors.general" class="p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-xs font-bold">
        <span x-text="errors.general"></span>
    </div>

    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Etiqueta del Evento</label>
            <button type="button" @click="modals.add.showNewLabel = !modals.add.showNewLabel"
                    class="text-[10px] font-black text-indigo-600 uppercase hover:underline">
                <span x-text="modals.add.showNewLabel ? '- Cancelar' : '+ Nueva'"></span>
            </button>
        </div>

        <div class="flex flex-wrap gap-2">
            <template x-for="lbl in labels" :key="lbl.etiqueta">
                <button type="button"
                        @click="selectExistingLabel('add', lbl)"
                        :class="modals.add.form.etiqueta === lbl.etiqueta ? 'ring-2 ring-indigo-500 ring-offset-1' : 'opacity-80'"
                        class="chip flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-slate-200 transition-all hover:scale-105">
                    <span class="swatch w-2 h-2 rounded-full" :style="`background:${lbl.color_etiqueta}`"></span>
                    <span class="text-[10px] font-black uppercase text-slate-700" x-text="lbl.etiqueta"></span>
                </button>
            </template>
        </div>

        <div x-show="modals.add.showNewLabel" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             class="p-3 bg-slate-50 rounded-xl border border-dashed border-indigo-300 shadow-inner">
            <div class="flex items-center gap-2">
                <input type="text" x-model.trim="modals.add.newLabel.titulo" 
                       class="flex-1 text-[10px] font-bold border-none bg-transparent focus:ring-0 uppercase placeholder-slate-400" 
                       placeholder="NOMBRE DE ETIQUETA...">
                
                <input type="color" x-model="modals.add.newLabel.color" 
                       class="w-8 h-8 rounded-lg border-none cursor-pointer p-0 bg-transparent">
                
                <button type="button" @click="pushNewLabel('add')" 
                        :disabled="!modals.add.newLabel.titulo"
                        class="text-[10px] font-black text-indigo-600 uppercase px-2 disabled:opacity-30">
                    Añadir
                </button>
            </div>
        </div>
    </div>

    <form @submit.prevent="submitCreate" class="space-y-4">
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Título del Registro</label>
            <input type="text" x-model="modals.add.form.titulo" required 
                   class="w-full px-4 py-2 rounded-xl border-slate-200 font-bold text-slate-700 bg-slate-50 text-xs focus:ring-indigo-500">
        </div>
        <div class="flex items-center gap-2 py-1">
            <input type="checkbox" id="add-all-day" x-model="modals.add.form.es_dia_completo" 
                   class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
            <label for="add-all-day" class="text-[10px] font-black text-slate-600 uppercase italic">Evento de día completo</label>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Inicio</label>
                <input :type="modals.add.form.es_dia_completo ? 'date' : 'datetime-local'"
                       x-model="modals.add.form.fecha_inicio" required 
                       class="w-full px-3 py-2 rounded-xl border-slate-200 font-bold text-slate-700 bg-slate-50 text-[10px] focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Fin</label>
                <input :type="modals.add.form.es_dia_completo ? 'date' : 'datetime-local'"
                       x-model="modals.add.form.fecha_fin" 
                       class="w-full px-3 py-2 rounded-xl border-slate-200 font-bold text-slate-700 bg-slate-50 text-[10px] focus:ring-indigo-500">
            </div>
        </div>
        <div class="flex items-center gap-2 py-1">
            <input type="checkbox" id="add-public" x-model="modals.add.form.es_publico" 
                   class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
            <label for="add-public" class="text-[10px] font-black text-slate-600 uppercase italic">Es publico</label>
        </div>
        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Ubicación / Área</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                    <i class="fas fa-map-marker-alt text-[10px]"></i>
                </span>
                <input type="text" x-model="modals.add.form.ubicacion" 
                       class="w-full pl-8 pr-4 py-2 rounded-xl border-slate-200 font-bold text-slate-700 bg-slate-50 text-xs focus:ring-indigo-500">
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Notas Adicionales</label>
            <textarea rows="3" x-model="modals.add.form.descripcion" 
                      class="w-full px-4 py-2 rounded-xl border-slate-200 font-bold text-slate-700 bg-slate-50 text-xs focus:ring-indigo-500"
                      placeholder="Detalles del aviso o reserva..."></textarea>
        </div>

        <div class="pt-4 flex gap-3">
            <button type="button" @click="modals.add.open = false" 
                    class="flex-1 py-4 rounded-xl bg-slate-100 text-slate-600 font-black text-[10px] uppercase hover:bg-slate-200 transition">
                Cancelar
            </button>
            <button type="submit" 
                    :style="`background: ${modals.add.form.color_etiqueta || '#4f46e5'}`"
                    class="flex-[2] py-4 rounded-xl text-white font-black text-[10px] uppercase shadow-lg hover:brightness-110 transition">
                Guardar Registro
            </button>
        </div>
    </form>
</div>