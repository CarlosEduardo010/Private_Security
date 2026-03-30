<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nuevo Comunicado') }}
        </h2>
    </x-slot>

    <div class="bg-white p-8 rounded-2xl shadow-lg border-t-8 border-indigo-600 max-w-lg mx-auto" x-data="{ destinatario: 'todos' }">
    <h3 class="text-xl font-black text-gray-800 mb-6 uppercase italic">Enviar Comunicado</h3>

    <form action="{{ route('comunicados.enviar') }}" method="POST" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Título</label>
            <input type="text" name="titulo" class="w-full rounded-xl border-gray-200 font-bold focus:ring-indigo-500" required>
        </div>

        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Mensaje</label>
            <textarea name="mensaje" rows="3" class="w-full rounded-xl border-gray-200 font-bold focus:ring-indigo-500" required></textarea>
        </div>
        <div class="border-t pt-4 mt-4 space-y-4" x-data="{ alCalendario: false }">
    <label class="flex items-center cursor-pointer">
        <input type="checkbox" name="agendar_evento" x-model="alCalendario" value="1" class="rounded text-indigo-600 mr-2">
        <span class="text-[10px] font-black text-gray-600 uppercase"> Marcar en el calendario</span>
    </label>

    <div x-show="alCalendario" x-transition class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Inicio (Mantenimiento)</label>
            <input type="datetime-local" name="fecha_inicio_evento" class="w-full rounded-xl border-gray-200 text-xs font-bold">
        </div>
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Fin Estimado</label>
            <input type="datetime-local" name="fecha_fin_evento" class="w-full rounded-xl border-gray-200 text-xs font-bold">
        </div>
    </div>
</div>

        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Enviar a:</label>
            <select name="tipo_destino" x-model="destinatario" class="w-full rounded-xl border-gray-200 font-bold">
                <option value="todos">Todos los usuarios</option>
                <option value="rol">Por Rol (Grupo)</option>
                <option value="individual">Usuario Específico 👤</option>
            </select>
        </div>

        <div x-show="destinatario == 'rol'" x-transition>
            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Seleccionar Rol</label>
            <select name="rol_id" class="w-full rounded-xl border-gray-200 font-bold">
                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div x-show="destinatario == 'individual'" x-transition>
            <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Seleccionar Usuario</label>
            <select name="user_id" class="w-full rounded-xl border-gray-200 font-bold select2">
                <option value="">-- Seleccionar Persona --</option>
                @foreach($usuarios as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role->nombre ?? 'Sin Rol' }})</option>
                @endforeach
            </select>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition shadow-md">
                Enviar Notificación
            </button>
        </div>
    </form>
    @if ($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

</div>
</x-app-layout>