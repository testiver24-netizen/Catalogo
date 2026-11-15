<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Productos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <form method="GET" action="{{ route('admin.productos.index') }}" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="buscar" value="{{ request('buscar') }}"
        placeholder="Buscar por nombre..."
        class="border-gray-300 rounded-md shadow-sm text-sm">

    <select name="categoria_id" class="border-gray-300 rounded-md shadow-sm text-sm">
        <option value="">Todas las categorías</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected(request('categoria_id') == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>

    <x-primary-button>Buscar</x-primary-button>
     <div class="bg-yellow-200 p-2 rounded-md">
        <b> Total Productos: </b>{{ $totalProductos }}
     </div>

    @if (request()->hasAny(['buscar', 'categoria_id']))
        <a href="{{ route('admin.productos.index') }}"
            class="inline-flex items-center px-4 py-2 text-sm text-gray-600 hover:underline">Limpiar</a>
    @endif
</form>
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium">Listado de Productos</h3>
                    <a href="{{ route('admin.productos.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                        Nuevo producto
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nro</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Código</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Categoría</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">P. compra</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">P. venta</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Stock</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($productos as $producto)
                                <tr>
                                    <td class="px-4 py-2">{{ $productos->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-2">{{ $producto->codigo }}</td>
                                    <td class="px-4 py-2">{{ $producto->nombre }}</td>
                                    <td class="px-4 py-2">{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($producto->precio_compra, 2) }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($producto->precio_venta, 2) }}</td>
                                    <td class="px-4 py-2 text-right {{ $producto->stock <= $producto->stock_minimo ? 'text-red-600 font-semibold' : '' }}">
                                        {{ $producto->stock }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-xs rounded {{ $producto->estado ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $producto->estado ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.productos.show', $producto) }}"
                                            class="text-indigo-600 hover:underline">Ver</a>
                                        {{-- <a href="{{ route('admin.productos.edit', $producto) }}"
                                            class="text-green-600 hover:underline">Editar</a> --}}

                                        <form action="{{ route('admin.productos.destroy', $producto) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm(@js('¿Eliminar el producto ' . $producto->nombre . '?'))">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-4 text-center text-gray-500">Sin productos</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $productos->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>