<div class="m-5" x-data="{ openNotif: false }" wire:poll.15s>
    <button @click="openNotif = !openNotif" 
            wire:poll.30s="actualizarNotificaciones"
            class="relative focus:outline-none">
        <x-icon-bell class="w-6 h-6 {{ $conteo > 0 ? 'text-indigo-600' : 'text-gray-500' }}" />
        @if($conteo > 0)
            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                {{ $conteo }}
            </span>
        @endif
    </button>

    <div x-show="openNotif" 
        @click.outside="openNotif = false" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        class="absolute right-0 mt-3 w-[600px] lg:w-[700px] bg-white border border-gray-100 rounded-2xl shadow-2xl z-[100] overflow-hidden"
        style="display: none;">
        
        <div class="m-4 px-6 py-4 bg-indigo-50/50 border-b border-gray-100 flex justify-between items-center">
            <span class="text-sm font-black uppercase text-indigo-600 tracking-widest">Centro de Alertas</span>
            @if($conteo > 0)
                <span class="text-xs bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full font-bold">Nuevas: {{ $conteo }}</span>
            @endif
        </div>

        <div class="max-h-[600px] overflow-y-auto">
            @forelse($misNotificaciones as $notif)
                <a href="{{ route('notificaciones.leer', $notif->id) }}" 
                   class="block p-5 border-b border-gray-50 hover:bg-indigo-50 transition">
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-gray-900">{{ $notif->titulo }}</span>
                        <p class="text-sm text-gray-600 line-clamp-3 mt-2">{{ $notif->mensaje }}</p>
                        <span class="text-xs text-indigo-500 mt-3 font-semibold uppercase">
                            <i class="far fa-clock mr-1"></i> {{ $notif->created_at->diffForHumans() }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="p-12 text-center">
                    <i class="fas fa-bell-slash text-gray-200 text-4xl mb-3"></i>
                    <p class="text-sm text-gray-400 italic font-medium">No hay alertas nuevas por ahora.</p>
                </div>
            @endforelse
        </div>

        <a href="{{ route('alertas.index') }}" class="block text-center py-4 text-xs font-bold text-indigo-600 hover:bg-indigo-50 transition uppercase tracking-widest border-t border-gray-100">
            Ver todas las alertas
        </a>
    </div>
</div>