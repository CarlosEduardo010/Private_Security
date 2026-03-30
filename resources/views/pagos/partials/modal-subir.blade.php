<div x-data="{ 
        open: false, 
        pagoId: null,
        fileName: '',
        previewUrl: null,
        handleFile(e) {
            const file = e.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            if (file.type.includes('image')) {
                this.previewUrl = URL.createObjectURL(file);
            } else {
                this.previewUrl = null;
            }
        }
     }" 
     @open-upload-modal.window="open = true; pagoId = $event.detail.id; fileName = ''; previewUrl = null"
     x-show="open" 
     x-cloak 
     class="fixed inset-0 z-[9999] bg-black/40 flex items-center justify-center p-4">
    
    <div @click.away="open = false" 
         class="w-full max-w-lg bg-white rounded-2xl shadow-2xl overflow-hidden ring-1 ring-slate-200 animate-in fade-in zoom-in duration-200">
        
        <div class="h-2 w-full bg-indigo-600"></div>

        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-800 uppercase italic">Subir Comprobante</h3>
                <button @click="open = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form :action="`/pagos/${pagoId}/comprobante`" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="border-2 border-dashed border-slate-200 rounded-2xl p-8 text-center hover:border-indigo-400 transition-colors relative">
                    <input type="file" name="comprobante" @change="handleFile" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required accept="image/*,.pdf">
                    
                    <template x-if="!fileName">
                        <div class="space-y-2">
                            <i class="fas fa-cloud-upload-alt text-4xl text-slate-300"></i>
                            <p class="text-xs font-black text-slate-400 uppercase">Arrastra o haz clic para seleccionar</p>
                            <p class="text-[9px] text-slate-400 font-bold">JPG, PNG o PDF (Máx. 2MB)</p>
                        </div>
                    </template>

                    <template x-if="fileName">
                        <div class="space-y-3">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" class="h-32 mx-auto rounded-lg shadow-sm object-cover">
                            </template>
                            <template x-if="!previewUrl">
                                <i class="fas fa-file-pdf text-4xl text-red-500"></i>
                            </template>
                            <p class="text-sm font-bold text-indigo-600" x-text="fileName"></p>
                        </div>
                    </template>
                </div>

                <div class="flex gap-3">
                    <button type="button" @click="open = false" class="flex-1 py-3 bg-slate-100 text-slate-500 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-200 transition">
                        Cancelar
                    </button>
                    <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">
                        Enviar Comprobante
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>