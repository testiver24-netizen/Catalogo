<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categorias</h2>
    </x-slot>

    <div class="py-12" x-data="{ categoria: { id: null, nombre: '' } }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium">Listado de Categorias</h3>
                    <x-primary-button x-data x-on:click.prevent="$dispatch('open-modal', 'crear-categoria')">
                        Nueva categoría
                    </x-primary-button>

                  
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Productos</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">estado</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($categorias as $categoria)
                            <tr>
                                <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2">{{ $categoria->nombre }}</td>
                                
                                <td class="px-4 py-2">{{ $categoria->productos_count }}</td>
                               <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-xs rounded {{ $categoria->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $categoria->is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                <td class="px-4 py-2 text-right space-x-2">
                                    <button type="button" class="text-indigo-600 hover:underline"
                                        x-on:click="categoria = { id: {{ $categoria->id }}, nombre: @js($categoria->nombre) }; $dispatch('open-modal', 'editar-categoria')">
                                        Editar
                                    </button>

                                    <form action="{{ route('admin.categorias.destroy', $categoria) }}" method="POST"
                                        class="inline" onsubmit="return confirm('¿Eliminar esta categoría?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-4 text-center text-gray-500">Sin categorías</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal crear --}}
        <x-modal name="crear-categoria" :show="$errors->any() && !old('_method')" focusable>
            <form method="POST" action="{{ route('admin.categorias.store') }}" class="p-6">
                @csrf
                <h2 class="text-lg font-medium text-gray-900">Nueva categoría</h2>

                <div class="mt-4">
                    <x-input-label for="nombre" value="Nombre" />
                    <x-text-input id="nombre" name="nombre" class="mt-1 block w-full" :value="old('nombre')" required />
                    <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                @checked(old('is_active', true))>
                            <span class="text-sm text-gray-700">Activo</span>
                        </label>

                <div class="mt-6 flex justify-end gap-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                    <x-primary-button>Guardar</x-primary-button>
                </div>
            </form>
        </x-modal>

        {{-- Modal editar --}}
        <x-modal name="editar-categoria" focusable>
            <form method="POST" :action="`{{ url('admin/categorias') }}/${categoria.id}`" class="p-6">
                @csrf @method('PUT')
                <h2 class="text-lg font-medium text-gray-900">Editar categoría</h2>

                <div class="mt-4">
                    <x-input-label for="nombre_edit" value="Nombre" />
                    <x-text-input id="nombre_edit" name="nombre" class="mt-1 block w-full"
                        x-model="categoria.nombre" required />
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1"
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
        x-model="categoria.is_active">
    <span class="text-sm text-gray-700">Activo</span>
</label>

                <div class="mt-6 flex justify-end gap-2">
                    <x-secondary-button x-on:click="$dispatch('close')">Cancelar</x-secondary-button>
                    <x-primary-button>Actualizar</x-primary-button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-layout>