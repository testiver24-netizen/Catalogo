<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle del producto
            </h2>
            <a href="{{ route('admin.productos.index') }}"
                class="text-sm text-gray-500 hover:text-gray-800">
                ← Volver
            </a>
        </div>
    </x-slot>

    @php
        $margen = $producto->precio_venta - $producto->precio_compra;
        $stockBajo = $producto->stock_minimo !== null && $producto->stock <= $producto->stock_minimo;
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                        {{-- Imagen guardada --}}
                        <div x-data="{ open: false }" class="md:col-span-1">
                            @if ($producto->imagen)
                                <img src="{{ asset('storage/' . $producto->imagen) }}"
                                    alt="{{ $producto->nombre }}"
                                    @click="open = true"
                                    class="w-full h-80 object-cover rounded-lg border border-gray-200 cursor-zoom-in">

                                <div x-show="open" x-cloak
                                    @click="open = false"
                                    @keydown.escape.window="open = false"
                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">
                                    <img src="{{ asset('storage/' . $producto->imagen) }}"
                                        alt="{{ $producto->nombre }}"
                                        class="max-h-full max-w-full rounded-lg">
                                </div>
                            @else
                                <div class="w-full h-80 flex items-center justify-center rounded-lg border border-dashed border-gray-300 bg-gray-50 text-sm text-gray-400">
                                    Sin imagen
                                </div>
                            @endif
                        </div>

                        {{-- Información --}}
                        <div class="md:col-span-2 space-y-6">

                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-800">{{ $producto->nombre }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Código: {{ $producto->codigo ?? 'Sin código' }}
                                    </p>
                                </div>

                                <span class="px-3 py-1 text-xs font-semibold rounded-full
                                    {{ $producto->estado ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $producto->estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </div>

                            <dl class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <dt class="text-xs text-gray-400">Categoría</dt>
                                    <dd class="font-medium">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-xs text-gray-400">Registrado</dt>
                                    <dd class="font-medium">{{ $producto->created_at?->format('d/m/Y ') ?? '—' }}</dd>
                                </div>
                                <div class="col-span-2">
                                    <dt class="text-xs text-gray-400">Descripción</dt>
                                    <dd>{{ $producto->descripcion ?: 'Sin descripción.' }}</dd>
                                </div>
                            </dl>

                            <div class="border-t border-gray-100"></div>

                            {{-- Precios e inventario --}}
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <p class="text-xs text-gray-400">Precio compra</p>
                                    <p class="text-lg font-bold">{{ number_format($producto->precio_compra, 2) }}</p>
                                </div>

                                <div class="border border-gray-200 rounded-lg p-4">
                                    <p class="text-xs text-gray-400">Precio venta</p>
                                    <p class="text-lg font-bold">{{ number_format($producto->precio_venta, 2) }}</p>
                                </div>

                                <div class="border border-gray-200 rounded-lg p-4">
                                    <p class="text-xs text-gray-400">Ganancia unidad</p>
                                    <p class="text-lg font-bold {{ $margen >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($margen, 2) }}
                                    </p>
                                </div>

                                <div class="border border-gray-200 rounded-lg p-4">
                                    <p class="text-xs text-gray-400">Stock</p>
                                    <p class="text-lg font-bold {{ $stockBajo ? 'text-amber-600' : '' }}">
                                        {{ $producto->stock }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Mínimo: {{ $producto->stock_minimo ?? '—' }}
                                    </p>
                                </div>
                            </div>

                            @if ($stockBajo)
                                <p class="text-sm text-amber-600">⚠ El stock está en el nivel mínimo o por debajo.</p>
                            @endif

                            {{-- Acciones --}}
                            <div class="flex justify-end gap-3 pt-2">
                                <a href="{{ route('admin.productos.index') }}"
                                    class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                                    Volver
                                </a>
                                <a href="{{ route('admin.productos.edit', $producto) }}"
                                    class="px-5 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-sm transition">
                                    Editar
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>