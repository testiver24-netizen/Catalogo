
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Configuración de la empresa
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Administra la información y los datos de contacto de tu negocio.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Mensajes --}}
            @if (session('success'))
                <div class="mb-5 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold mb-2">Revisa los siguientes campos:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.ajustes.update', 1) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">

                    {{-- INFORMACIÓN GENERAL --}}
                    <section class="bg-white border border-gray-200 rounded-xl shadow-sm">

                        <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center text-red-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Información general</h3>
                                <p class="text-sm text-gray-500">Datos principales de tu empresa.</p>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre de la empresa <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="nombre_empresa"
                                    value="{{ old('nombre_empresa', $ajuste?->nombre_empresa) }}"
                                    placeholder="Ej. Clínica Dental Santa Fe"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Slogan o descripción <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="descripcion_slogan"
                                    value="{{ old('descripcion_slogan', $ajuste?->descripcion_slogan) }}"
                                    placeholder="Ej. Cuidamos tu sonrisa"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Correo electrónico <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email"
                                    value="{{ old('email', $ajuste?->email) }}"
                                    placeholder="contacto@empresa.com"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Teléfono <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="telefono"
                                    value="{{ old('telefono', $ajuste?->telefono) }}"
                                    placeholder="Ej. 70000000"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                        </div>
                    </section>

                    {{-- UBICACIÓN Y HORARIOS --}}
                    <section class="bg-white border border-gray-200 rounded-xl shadow-sm">

                        <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Ubicación y atención</h3>
                                <p class="text-sm text-gray-500">Información para que tus clientes te encuentren.</p>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Dirección
                                </label>
                                <input type="text" name="direccion"
                                    value="{{ old('direccion', $ajuste?->direccion) }}"
                                    placeholder="Dirección de la empresa"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Horario de atención
                                </label>
                                <input type="text" name="horario"
                                    value="{{ old('horario', $ajuste?->horario) }}"
                                    placeholder="Lunes a viernes: 08:00 - 18:00"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Código de inserción del mapa (iframe src)
                                </label>
                                <textarea name="mapa_Src" rows="3"
                                    placeholder="https://www.google.com/maps/embed?..."
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">{{ old('mapa_Src', $ajuste?->mapa_Src) }}</textarea>
                                <p class="text-xs text-gray-400 mt-2">
                                    Pega la URL del atributo src del mapa de Google Maps.
                                </p>
                            </div>

                        </div>
                    </section>

                    {{-- REDES SOCIALES --}}
                    <section class="bg-white border border-gray-200 rounded-xl shadow-sm">

                        <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center text-green-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 8h10M7 12h6m-6 4h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800">Redes sociales y contacto</h3>
                                <p class="text-sm text-gray-500">Enlaces para conectar con tus clientes.</p>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Número de WhatsApp
                                </label>
                                <input type="text" name="whatsapp_numero"
                                    value="{{ old('whatsapp_numero', $ajuste?->whatsapp_numero) }}"
                                    placeholder="Ej. 59170000000"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    URL de WhatsApp
                                </label>
                                <input type="text" name="whatsapp_url"
                                    value="{{ old('whatsapp_url', $ajuste?->whatsapp_url) }}"
                                    placeholder="https://wa.me/59170000000"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    URL de Facebook
                                </label>
                                <input type="text" name="facebook_url"
                                    value="{{ old('facebook_url', $ajuste?->facebook_url) }}"
                                    placeholder="https://facebook.com/tuempresa"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500">
                            </div>

                        </div>
                    </section>

                    {{-- BOTÓN --}}
                    <div class="flex justify-end items-center gap-3 bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>

                            Guardar cambios
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</x-app-layout>
