<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lista de Usuarios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('usuarios.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                            + Nuevo Usuario
                        </a>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $user->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $user->role->nombre ?? 'Sin Rol' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <button class="toggle-status px-2 inline-flex text-xs leading-5 font-semibold rounded-full cursor-pointer transition {{ $user->activo ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}" 
                                                data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->name }}">
                                            {{ $user->activo ? 'Activo' : 'Inactivo' }}
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
document.querySelectorAll('.toggle-status').forEach(button => {
    button.addEventListener('click', async function() {
        const userId = this.dataset.userId;
        const userName = this.dataset.userName;
        
        try {
            const response = await fetch(`/usuarios/${userId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                
                // Actualizar el botón
                if (data.activo) {
                    this.classList.remove('bg-gray-100', 'text-gray-800', 'hover:bg-gray-200');
                    this.classList.add('bg-green-100', 'text-green-800', 'hover:bg-green-200');
                    this.textContent = 'Activo';
                } else {
                    this.classList.remove('bg-green-100', 'text-green-800', 'hover:bg-green-200');
                    this.classList.add('bg-gray-100', 'text-gray-800', 'hover:bg-gray-200');
                    this.textContent = 'Inactivo';
                }
                
                // Mostrar notificación
                alert(data.message);
            } else {
                alert('Error al cambiar el estado');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al procesar la solicitud');
        }
    });
});
</script>
