
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Fotografías de productos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium">
                        Listado de fotografías
                    </h3>
                     <a href="{{ route('productos.fotos.create') }}"
            class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">
            Agregar fotografías
        </a>

                    <a href="{{ route('admin.productos.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase tracking-widest rounded-md hover:bg-gray-700">
                        Volver a productos
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nro</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Imagen</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ruta</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($productoFotos as $foto)
                                <tr>
                                    <td class="px-4 py-2">
                                        {{ $productoFotos->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-2">
                                        <img src="{{ asset('storage/' . $foto->ruta) }}"
                                            alt="Fotografía del producto"
                                            class="w-16 h-16 object-cover rounded border">
                                    </td>

                                    <td class="px-4 py-2">
                                        {{ $foto->producto?->nombre ?? 'Producto eliminado' }}
                                    </td>

                                    <td class="px-4 py-2 text-sm text-gray-600">
                                        {{ $foto->ruta }}
                                    </td>

                                    <td class="px-4 py-2">
                                        {{ $foto->created_at?->format('d/m/Y') }}
                                    </td>

                                    <td class="px-4 py-2 text-right whitespace-nowrap">
                                        <a href="{{ asset('storage/' . $foto->ruta) }}"
                                            target="_blank"
                                            class="text-indigo-600 hover:underline">
                                            Ver
                                        </a>

                                        {{-- <form action="{{ route('admin.productos.fotos.destroy', $foto) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('¿Eliminar esta fotografía?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="text-red-600 hover:underline ml-2">
                                                Eliminar
                                            </button>
                                        </form> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                        Sin fotografías adicionales
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-4">
                    {{ $productoFotos->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
