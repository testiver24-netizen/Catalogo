<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Agregar fotografías adicionales
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('productos.fotos.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    {{-- Buscar producto --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Buscar producto
                        </label>

                        <input type="text"
                            id="buscar-producto"
                            placeholder="Buscar por nombre o código..."
                            autocomplete="off"
                            class="w-full border-gray-300 rounded-md shadow-sm">

                        <p class="text-xs text-gray-500 mt-1">
                            Escribe el nombre o código para filtrar los productos.
                        </p>
                    </div>

                    {{-- Seleccionar producto --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Producto
                        </label>

                        <select name="producto_id"
                            id="producto_id"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required>

                            <option value="">Seleccione un producto</option>

                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    @selected(old('producto_id') == $producto->id)>
                                    {{ $producto->codigo }} - {{ $producto->nombre }}
                                </option>
                            @endforeach

                        </select>

                        @error('producto_id')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Fotografías --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Fotografías adicionales
                        </label>

                        <input type="file"
                            name="fotos[]"
                            id="fotos"
                            accept="image/*"
                            multiple
                            required
                            class="w-full border border-gray-300 rounded-md p-2">

                        <p class="text-gray-500 text-xs mt-2">
                            Puedes seleccionar hasta 4 imágenes.
                            Formatos: JPG, PNG y WebP. Máximo 5 MB por imagen.
                        </p>

                        <p id="aviso-fotos" class="text-red-600 text-sm mt-1 hidden"></p>

                        @error('fotos')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror

                        @foreach ($errors->get('fotos.*') as $errores)
                            @foreach ($errores as $error)
                                <p class="text-red-600 text-sm mt-1">{{ $error }}</p>
                            @endforeach
                        @endforeach

                        {{-- Previsualización --}}
                        <div id="preview-fotos"
                            class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4"></div>
                    </div>

                    {{-- Botón --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm hover:bg-gray-700">
                            Guardar fotografías
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ---------- Buscador de productos ----------
            const buscador = document.getElementById('buscar-producto');
            const selector = document.getElementById('producto_id');

            const opciones = Array.from(selector.options).slice(1);

            buscador.addEventListener('input', function () {
                const termino = this.value.toLowerCase().trim();

                opciones.forEach(option => {
                    const texto = option.textContent.toLowerCase();

                    option.hidden = !texto.includes(termino);
                });

                // Si la opción seleccionada ya no coincide, limpiar selección.
                if (selector.selectedOptions[0]?.hidden) {
                    selector.value = '';
                }
            });

            // ---------- Previsualización de fotos ----------
            const inputFotos = document.getElementById('fotos');
            const preview    = document.getElementById('preview-fotos');
            const aviso      = document.getElementById('aviso-fotos');
            const MAX_FOTOS  = 4;
            const MAX_BYTES  = 5 * 1024 * 1024;

            inputFotos.addEventListener('change', function () {
                preview.innerHTML = '';
                aviso.classList.add('hidden');

                const archivos = Array.from(this.files);

                if (archivos.length > MAX_FOTOS) {
                    aviso.textContent = `Solo puedes seleccionar hasta ${MAX_FOTOS} imágenes.`;
                    aviso.classList.remove('hidden');
                    this.value = '';
                    return;
                }

                archivos.forEach(archivo => {
                    const muyGrande = archivo.size > MAX_BYTES;
                    const url = URL.createObjectURL(archivo);

                    const tarjeta = document.createElement('div');
                    tarjeta.className =
                        'relative rounded-lg overflow-hidden border shadow-sm bg-gray-50 ' +
                        (muyGrande ? 'border-red-400' : 'border-gray-200');

                    tarjeta.innerHTML = `
                        <img src="${url}" alt="" class="w-full h-32 object-cover">
                        <div class="p-2">
                            <p class="text-xs text-gray-700 truncate"></p>
                            <p class="text-xs ${muyGrande ? 'text-red-600 font-medium' : 'text-gray-500'}">
                                ${(archivo.size / 1024 / 1024).toFixed(2)} MB
                                ${muyGrande ? '· supera 5 MB' : ''}
                            </p>
                        </div>
                    `;

                    // El nombre se inserta como texto (evita inyectar HTML)
                    tarjeta.querySelector('p').textContent = archivo.name;

                    // Libera memoria cuando la imagen ya cargó
                    tarjeta.querySelector('img').onload = () => URL.revokeObjectURL(url);

                    preview.appendChild(tarjeta);
                });
            });
        });
    </script>
</x-app-layout>