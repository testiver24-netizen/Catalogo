
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    Nuevo producto
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    Registra un nuevo producto en tu inventario.
                </p>
            </div>

            <a href="{{ route('admin.productos.index') }}"
                class="text-sm text-gray-500 hover:text-gray-800">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-6 px-4">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white border border-gray-200 rounded-xl shadow-sm">

                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-800">
                        Información del producto
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">
                        Completa los datos para registrar el producto.
                    </p>
                </div>

                <form method="POST"
                    action="{{ route('admin.productos.store') }}"
                    enctype="multipart/form-data"
                    x-data="{ preview: null }"
                    class="p-6 space-y-5">

                    @csrf

                    {{-- Información general --}}
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">
                            Datos generales
                        </h4>

                        <div class="grid grid-cols-2 gap-4">

                            <div class="col-span-2">
                                <x-input-label for="nombre" value="Nombre del producto" />
                                <x-text-input id="nombre" name="nombre"
                                    class="mt-1 block w-full text-sm"
                                    :value="old('nombre')" required maxlength="150"
                                    placeholder="Ej. Televisor Samsung 50 pulgadas" />
                                <x-input-error :messages="$errors->get('nombre')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="codigo" value="Código" />
                                <x-text-input id="codigo" name="codigo"
                                    class="mt-1 block w-full text-sm"
                                    :value="old('codigo')" required
                                    placeholder="PROD-001" />
                                <x-input-error :messages="$errors->get('codigo')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="categoria_id" value="Categoría" />
                                <select id="categoria_id" name="categoria_id"
                                    class="mt-1 block w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Sin categoría</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}"
                                            @selected(old('categoria_id') == $categoria->id)>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('categoria_id')" class="mt-1" />
                            </div>

                            <div class="col-span-2">
                                <x-input-label for="descripcion" value="Descripción" />
                                <textarea id="descripcion" name="descripcion"
                                    rows="2" maxlength="255"
                                    placeholder="Describe brevemente el producto..."
                                    class="mt-1 block w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('descripcion') }}</textarea>
                                <x-input-error :messages="$errors->get('descripcion')" class="mt-1" />
                            </div>

                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    {{-- Precios e inventario --}}
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">
                            Precios e inventario
                        </h4>

                        <div class="grid grid-cols-2 gap-4">

                            <div>
                                <x-input-label for="precio_compra" value="Precio de compra" />
                                <x-text-input id="precio_compra" name="precio_compra"
                                    type="number" step="0.01" min="0"
                                    class="mt-1 block w-full text-sm"
                                    :value="old('precio_compra')" required
                                    placeholder="0.00" />
                                <x-input-error :messages="$errors->get('precio_compra')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="precio_venta" value="Precio de venta" />
                                <x-text-input id="precio_venta" name="precio_venta"
                                    type="number" step="0.01" min="0"
                                    class="mt-1 block w-full text-sm"
                                    :value="old('precio_venta')" required
                                    placeholder="0.00" />
                                <x-input-error :messages="$errors->get('precio_venta')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="stock" value="Stock inicial" />
                                <x-text-input id="stock" name="stock"
                                    type="number" min="0"
                                    class="mt-1 block w-full text-sm"
                                    :value="old('stock', 0)" required
                                    placeholder="0" />
                                <x-input-error :messages="$errors->get('stock')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="stock_minimo" value="Stock mínimo" />
                                <x-text-input id="stock_minimo" name="stock_minimo"
                                    type="number" min="0"
                                    class="mt-1 block w-full text-sm"
                                    :value="old('stock_minimo', 5)" required
                                    placeholder="5" />
                                <x-input-error :messages="$errors->get('stock_minimo')" class="mt-1" />
                            </div>

                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    {{-- Imagen --}}
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-3">
                            Imagen del producto
                        </h4>

                        <div class="flex items-start gap-4">

                            <div class="w-24 h-24 shrink-0 rounded-lg border border-dashed border-gray-300 bg-gray-50 flex items-center justify-center overflow-hidden">
                                <template x-if="preview">
                                    <img :src="preview"
                                        class="w-full h-full object-cover"
                                        alt="Vista previa">
                                </template>

                                <span x-show="!preview"
                                    class="text-xs text-gray-400">
                                    Sin imagen
                                </span>
                            </div>

                            <div class="flex-1">
                                <input id="imagen" name="imagen"
                                    type="file" accept="image/*"
                                    class="block w-full text-xs text-gray-500
                                    file:mr-3 file:py-2 file:px-3
                                    file:rounded-md file:border-0
                                    file:bg-gray-100 file:text-gray-700
                                    hover:file:bg-gray-200"
                                    x-on:change="
                                        const f = $event.target.files[0];
                                        preview = f ? URL.createObjectURL(f) : null;
                                    ">

                                <p class="text-xs text-gray-400 mt-2">
                                    Selecciona una imagen para identificar el producto.
                                </p>

                                <x-input-error :messages="$errors->get('imagen')" class="mt-1" />
                            </div>

                        </div>
                    </div>

                    <div class="border-t border-gray-100"></div>

                    {{-- Estado --}}
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-700">
                                Estado del producto
                            </p>
                            <p class="text-xs text-gray-400">
                                Indica si estará disponible en el sistema.
                            </p>
                        </div>

                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="estado" value="0">
                            <input type="checkbox" name="estado" value="1"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                @checked(old('estado', true))>
                            <span class="text-sm text-gray-700">Activo</span>
                        </label>
                    </div>

                    {{-- Botones --}}
                    <div class="flex justify-end gap-3 pt-3">
                        <a href="{{ route('admin.productos.index') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Cancelar
                        </a>

                        <button type="submit"
                            class="px-5 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-sm transition">
                            Guardar producto
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
