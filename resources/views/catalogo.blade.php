<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo | Mi Tienda</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

@php
    // === DATOS DE TU NEGOCIO (cámbialos) ===
    $negocio   = $ajustes->nombre_empresa?? '-';
    $slogan    =  $ajustes->descripcion_slogan?? '-';
    $whatsapp  = $ajustes->whatsapp_numero?? '-';            // código país + número, sin + ni espacios
    $telefono  = $ajustes->telefono?? '-'; 
    $email     = $ajustes->email?? '-';
    $direccion = $ajustes->direccion?? '-';
    $horario   = $ajustes->horario?? '-'; ;
    $facebook  = 'https://facebook.com/mitienda';
    $mapaSrc   = 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d14763.332039595049!2d-63.204675989329324!3d-17.792512698658093!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses!2sbo!4v1794715899643!5m2!1ses!2sbo';
    $fotos     = ['negocio/foto1.jpg', 'negocio/foto2.jpg', 'negocio/foto3.jpg', 'negocio/foto4.jpg']; // en public/negocio/
@endphp

    {{-- Barra superior --}}
    <header class="bg-white/90 backdrop-blur sticky top-0 z-20 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
            <a href="{{ route('catalogo') }}" class="text-red-600 text-xl font-extrabold whitespace-nowrap">
                {{ $negocio }}
            </a>

            <form method="GET" action="{{ route('catalogo') }}" class="flex flex-1 max-w-2xl">
                @if (request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                    placeholder="Buscar productos..."
                    class="w-full rounded-l-full border border-gray-300 px-4 py-2 text-sm focus:ring-red-500 focus:border-red-500">
                <button class="bg-red-600 text-white px-5 rounded-r-full text-sm font-medium hover:bg-red-700 transition">
                    Buscar
                </button>
            </form>

            <nav class="hidden md:flex gap-5 text-sm font-medium text-gray-600">
                <a href="#productos" class="hover:text-red-600">Productos</a>
                <a href="#nosotros" class="hover:text-red-600">Nosotros</a>
                {{-- <a href="#ubicacion" class="hover:text-red-600">Ubicación</a> --}}
                <a href="#contacto" class="hover:text-red-600">Contacto</a>
            </nav>
        </div>
    </header>

    {{-- Hero --}}
    <section class="bg-gradient-to-br from-green-600 via-green-500 to-green-700 text-white">
        <div class="max-w-7xl mx-auto px-4 py-12 md:py-16 text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold">{{ $slogan }}</h1>
            <p class="mt-3 text-white/90 text-sm md:text-base">
                Visítanos o escríbenos por WhatsApp y te atendemos al instante.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="#productos"
                    class="bg-white text-red-600 font-semibold px-6 py-2.5 rounded-full shadow hover:bg-gray-100 transition">
                    Ver productos
                </a>
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank"
                    class="bg-green-500 text-white font-semibold px-6 py-2.5 rounded-full shadow hover:bg-green-600 transition">
                    Escribir por WhatsApp
                </a>
            </div>
        </div>
    </section>

    {{-- Catálogo --}}
    <div id="productos" class="max-w-7xl mx-auto px-4 py-8 lg:flex lg:gap-6 scroll-mt-20">

        {{-- Categorías --}}
        <aside class="lg:w-56 shrink-0 mb-4 lg:mb-0">
            <div class="lg:bg-white lg:rounded-xl lg:shadow-sm lg:border lg:border-gray-100 lg:p-4 lg:sticky lg:top-20">
                <h3 class="hidden lg:block font-semibold mb-3">Categorías</h3>

                <div class="flex lg:flex-col gap-2 overflow-x-auto pb-2 lg:pb-0">
                    <a href="{{ route('catalogo', request()->only('buscar')) }}"
                        class="whitespace-nowrap px-3 py-1.5 rounded-full lg:rounded-md text-sm transition
                        {{ !request('categoria') ? 'bg-red-600 text-white' : 'bg-white lg:bg-transparent hover:bg-red-50' }}">
                        Todas
                    </a>

                    @foreach ($categorias as $categoria)
                        <a href="{{ route('catalogo', array_merge(request()->only('buscar'), ['categoria' => $categoria->id])) }}"
                            class="whitespace-nowrap px-3 py-1.5 rounded-full lg:rounded-md text-sm flex justify-between gap-3 transition
                            {{ request('categoria') == $categoria->id ? 'bg-red-600 text-white' : 'bg-white lg:bg-transparent hover:bg-red-50' }}">
                            <span>{{ $categoria->nombre }}</span>
                            <span class="opacity-70">{{ $categoria->productos_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>

        {{-- Productos --}}
        <main class="flex-1">
            <p class="text-sm text-gray-500 mb-4">{{ $productos->total() }} productos</p>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @forelse ($productos as $producto)
                    <div class="group bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 overflow-hidden flex flex-col">

                        {{-- Imagen --}}
                        <div class="relative aspect-square bg-gray-100 overflow-hidden">
                            @if ($producto->imagen)
                                <img src="{{ asset('storage/' . $producto->imagen) }}"
                                    alt="{{ $producto->nombre }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                    <span class="text-5xl font-bold text-gray-400">
                                        {{ strtoupper(mb_substr($producto->nombre, 0, 1)) }}
                                    </span>
                                </div>
                            @endif

                            @if ($producto->stock <= 0)
                                <span class="absolute top-2 left-2 bg-gray-800 text-white text-xs px-2 py-1 rounded-full">Agotado</span>
                            @elseif ($producto->stock <= $producto->stock_minimo)
                                <span class="absolute top-2 left-2 bg-orange-500 text-white text-xs px-2 py-1 rounded-full">¡Últimas {{ $producto->stock }}!</span>
                            @endif
                        </div>

                        <div class="p-3 flex flex-col flex-1">
                            <span class="text-[11px] uppercase tracking-wide text-gray-400">
                                {{ $producto->categoria?->nombre }}
                            </span>
                            <h2 class="text-sm font-medium line-clamp-2 mt-0.5">{{ $producto->nombre }}</h2>

                            <p class="text-xs text-gray-500 mt-1 line-clamp-2 flex-1">
                                {{ $producto->descripcion }}
                            </p>

                            <div class="mt-2 text-red-600 font-extrabold text-xl">
                                Bs {{ number_format($producto->precio_venta, 2) }}
                            </div>

                            @if ($producto->stock > 0)
                                {{-- Enlace al detalle que cubre la tarjeta --}}
    <a href="{{ route('producto.detalle', $producto) }}"
       class="absolute inset-0 z-0" aria-label="Ver detalle de {{ $producto->nombre }}"></a>
                                <a target="_blank"
                                    href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hola, me interesa: ' . $producto->nombre . ' (Bs ' . number_format($producto->precio_venta, 2) . ')') }}"
                                    class="mt-3 text-center bg-green-500 hover:bg-green-600 text-white text-sm font-semibold py-2 rounded-lg transition">
                                    Pedir por WhatsApp
                                </a>
                            @else
                                <span class="mt-3 text-center bg-gray-200 text-gray-500 text-sm font-semibold py-2 rounded-lg">
                                    No disponible
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-500 py-12">No se encontraron productos.</p>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $productos->links() }}
            </div>
        </main>
    </div>

    {{-- Fotos del negocio --}}
    <section id="nosotros" class="bg-white py-12 scroll-mt-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-center">Conoce nuestro negocio</h2>
            <p class="text-center text-gray-500 text-sm mt-1 mb-8">Así es nuestra tienda por dentro y por fuera.</p>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                {{-- @foreach ($fotos as $foto) --}}
                    <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/imgtienda/foto.jpg') }}" alt="Foto de " loading="lazy"
                            class="w-full h-full object-cover hover:scale-110 transition duration-500">
                    </div>
                    <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/imgtienda/foto.jpg') }}" alt="Foto de " loading="lazy"
                            class="w-full h-full object-cover hover:scale-110 transition duration-500">
                    </div>
                    <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/imgtienda/foto.jpg') }}" alt="Foto de " loading="lazy"
                            class="w-full h-full object-cover hover:scale-110 transition duration-500">
                    </div>
                    <div class="aspect-square rounded-xl overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/imgtienda/foto.jpg') }}" alt="Foto de " loading="lazy"
                            class="w-full h-full object-cover hover:scale-110 transition duration-500">
                    </div>
                {{-- @endforeach --}}
            </div>
        </div>
    </section>

    {{-- Ubicación y contacto --}}
    <section id="ubicacion" class="py-12 scroll-mt-16">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-6">

            {{-- Mapa --}}
            <div class="rounded-xl overflow-hidden shadow-sm border border-gray-200 min-h-[320px] bg-white">
                <iframe src="{{ $mapaSrc }}" class="w-full h-full min-h-[320px]" style="border:0"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>

            {{-- Contacto --}}
            <div id="contacto" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 scroll-mt-20">
                <h2 class="text-2xl font-bold">Contáctanos</h2>

                <ul class="mt-5 space-y-4 text-sm">
                    <li class="flex gap-3">
                        <span class="text-red-600 text-lg">📍</span>
                        <div>
                            <p class="font-semibold">Dirección</p>
                            <p class="text-gray-600">{{ $direccion }}</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-red-600 text-lg">📞</span>
                        <div>
                            <p class="font-semibold">Teléfono</p>
                            <a href="tel:{{ preg_replace('/\s+/', '', $telefono) }}" class="text-gray-600 hover:text-red-600">{{ $telefono }}</a>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-red-600 text-lg">✉️</span>
                        <div>
                            <p class="font-semibold">Correo</p>
                            <a href="mailto:{{ $email }}" class="text-gray-600 hover:text-red-600">{{ $email }}</a>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="text-red-600 text-lg">🕒</span>
                        <div>
                            <p class="font-semibold">Horario</p>
                            <p class="text-gray-600">{{ $horario }}</p>
                        </div>
                    </li>
                </ul>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank"
                        class="bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                        WhatsApp
                    </a>
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank"
                        class="bg-black hover:bg-dark-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                        Tiktok
                    </a>
                    @if ($ajustes->facebook_url?? null)
                      <a href="{{ $facebook }}" target="_blank"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                        Facebook
                    </a>  
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Pie --}}
    <footer class="bg-gray-900 text-gray-400 text-sm">
        <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col md:flex-row justify-between items-center gap-2">
            <p>© {{ date('Y') }} {{ $negocio }}. Todos los derechos reservados.</p>
            <p>{{ $direccion }}</p>
        </div>
    </footer>

    {{-- Botón flotante WhatsApp --}}
    <a href="https://wa.me/{{ $whatsapp }}" target="_blank"
        class="fixed bottom-5 right-5 z-30 bg-green-500 hover:bg-green-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-2xl transition">
        💬
    </a>
</body>
</html>