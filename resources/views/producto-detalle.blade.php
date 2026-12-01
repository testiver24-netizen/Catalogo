<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $producto->nombre ?? 'Producto' }} | {{ $ajustes->nombre_empresa ?? 'Mi Tienda' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        #lightbox-img {
            transition: opacity .25s ease;
        }

        .miniatura {
            transition: all .2s ease;
        }

        .miniatura:hover {
            transform: translateY(-3px);
        }

        #lightbox-miniaturas {
            scrollbar-width: thin;
            scrollbar-color: #9ca3af transparent;
        }

        #foto-grande {
            transition: transform .4s ease, opacity .25s ease;
        }

        #foto-grande:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased">

@php
    $negocio  = $ajustes->nombre_empresa ?? 'Mi Tienda';
    $whatsapp = $ajustes->whatsapp_numero ?? '';
    $stock    = (int) ($producto->stock ?? 0);
    $precio   = (float) ($producto->precio_venta ?? 0);

    // Imagen principal + fotografías adicionales (todas con URL completa)
    $fotos = collect();

    if (!empty($producto->imagen)) {
        $fotos->push(asset('storage/' . $producto->imagen));
    }

    foreach (($producto->fotos ?? collect()) as $f) {
        if (!empty($f->ruta)) {
            $fotos->push(asset('storage/' . $f->ruta));
        }
    }

    // La principal es la primera de la lista (ya con URL correcta)
    $fotoPrincipal = $fotos->first();
@endphp

{{-- HEADER --}}

<header class="bg-white/90 backdrop-blur sticky top-0 z-20 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

        <a href="{{ route('catalogo') }}"
           class="text-red-600 text-xl font-extrabold whitespace-nowrap">
            {{ $negocio }}
        </a>

        <a href="{{ route('catalogo') }}"
           class="text-sm font-medium text-gray-600 hover:text-red-600">
            ← Volver al catálogo
        </a>

    </div>
</header>


{{-- PRODUCTO --}}

<main class="max-w-7xl mx-auto px-4 py-8">

<section class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">

    {{-- GALERÍA --}}

    <div>

        {{-- IMAGEN PRINCIPAL --}}

        <div class="aspect-square bg-white rounded-xl overflow-hidden border border-gray-200 relative">

            @if ($fotoPrincipal)

                <img
                    id="foto-grande"
                    src="{{ $fotoPrincipal }}"
                    alt="{{ $producto->nombre ?? 'Producto' }}"
                    class="w-full h-full object-contain cursor-zoom-in"
                    onclick="abrirGaleria()"
                >

                @if ($fotos->count() > 1)
                    <span class="absolute bottom-3 right-3 bg-black/60 text-white text-xs px-3 py-1 rounded-full">
                        <span id="contador-principal">1 / {{ $fotos->count() }}</span>
                    </span>
                @endif

            @else

                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                    <span class="text-7xl font-bold text-gray-300">
                        {{ strtoupper(mb_substr($producto->nombre ?? 'P', 0, 1)) }}
                    </span>
                </div>

            @endif

        </div>


        {{-- MINIATURAS --}}

        @if ($fotos->count() > 1)

            <div class="mt-4 flex gap-3 overflow-x-auto pb-2">

                @foreach ($fotos as $i => $url)

                    <button
                        type="button"
                        onclick="seleccionarImagen({{ $i }})"
                        class="miniatura shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2
                        {{ $i === 0 ? 'border-orange-500' : 'border-transparent' }}"
                    >

                        <img
                            src="{{ $url }}"
                            alt="Vista {{ $i + 1 }}"
                            class="w-full h-full object-contain bg-white"
                        >

                    </button>

                @endforeach

            </div>

        @endif

    </div>


    {{-- INFORMACIÓN DEL PRODUCTO --}}

    <div class="pt-2">

        <span class="text-xs uppercase tracking-wide text-gray-400">
            {{ $producto->categoria->nombre ?? 'Sin categoría' }}
        </span>

        <h1 class="text-3xl font-extrabold mt-2">
            {{ $producto->nombre ?? 'Producto' }}
        </h1>

        <div class="mt-4 text-red-600 font-extrabold text-3xl">
            Bs {{ number_format($precio, 2) }}
        </div>

        <div class="mt-3 text-sm">

            @if ($stock <= 0)

                <span class="text-gray-600">❌ Agotado</span>

            @elseif ($stock <= (int)($producto->stock_minimo ?? 0))

                <span class="text-orange-600">
                    ⚠️ ¡Últimas {{ $stock }} unidades!
                </span>

            @else

                <span class="text-green-600">
                    ✅ Disponible ({{ $stock }})
                </span>

            @endif

        </div>

        <div class="mt-8">
            <h2 class="font-semibold mb-2">Descripción</h2>

            <p class="text-gray-600 text-sm whitespace-pre-line">
                {{ !empty($producto->descripcion) ? $producto->descripcion : 'Sin descripción disponible.' }}
            </p>
        </div>

        <div class="mt-8">

            @if ($stock > 0 && $whatsapp !== '')

                <a
                    target="_blank"
                    rel="noopener noreferrer"
                    href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Hola, me interesa: ' . ($producto->nombre ?? 'producto')) }}"
                    class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-lg transition"
                >
                    Pedir por WhatsApp
                </a>

            @else

                <span class="inline-block bg-gray-200 text-gray-500 font-semibold px-6 py-3 rounded-lg">
                    No disponible
                </span>

            @endif

        </div>

    </div>

</section>

</main>


{{-- LIGHTBOX --}}

<div
    id="lightbox"
    class="hidden fixed inset-0 z-50 bg-black/80 backdrop-blur-sm items-center justify-center p-4"
    onclick="cerrarGaleria(event)"
>

    <div
        class="relative w-full max-w-3xl flex flex-col items-center"
        onclick="event.stopPropagation()"
    >

        {{-- CERRAR --}}

        <button
            type="button"
            onclick="cerrarGaleria()"
            class="absolute -top-12 right-0 text-white text-4xl leading-none hover:text-orange-400 transition"
        >
            &times;
        </button>


        {{-- VISOR --}}

        <div class="relative w-full flex items-center justify-center">

            {{-- ANTERIOR --}}

            <button
                type="button"
                onclick="cambiarImagen(-1)"
                class="absolute left-0 md:-left-6 z-10 w-11 h-11 rounded-full bg-white hover:bg-gray-200 shadow-lg flex items-center justify-center text-gray-900 text-3xl transition"
            >
                &#8249;
            </button>


            {{-- IMAGEN AMPLIADA --}}

            <div class="w-full max-w-lg aspect-square bg-white rounded-xl overflow-hidden shadow-2xl">

                <img
                    id="lightbox-img"
                    src=""
                    alt="Fotografía del producto"
                    class="w-full h-full object-contain"
                >

            </div>


            {{-- SIGUIENTE --}}

            <button
                type="button"
                onclick="cambiarImagen(1)"
                class="absolute right-0 md:-right-6 z-10 w-11 h-11 rounded-full bg-white hover:bg-gray-200 shadow-lg flex items-center justify-center text-gray-900 text-3xl transition"
            >
                &#8250;
            </button>

        </div>


        {{-- CONTADOR --}}

        <span id="contador-fotos" class="text-white text-sm mt-4"></span>


        {{-- MINIATURAS INFERIORES --}}

        <div
            id="lightbox-miniaturas"
            class="flex justify-start md:justify-center gap-3 mt-3 max-w-full overflow-x-auto pb-3 px-2"
        ></div>

    </div>

</div>


{{-- JAVASCRIPT --}}

<script>

    // Fotografías proporcionadas por Laravel
    const FOTOS = @json($fotos->values());

    let indiceActual = 0;


    // SELECCIONAR IMAGEN PRINCIPAL

    function seleccionarImagen(i) {

        if (!FOTOS[i]) return;

        indiceActual = i;

        const principal = document.getElementById('foto-grande');

        if (principal) {
            principal.src = FOTOS[i];
        }

        actualizarMiniaturasPrincipales();
        actualizarContadorPrincipal();

    }


    // ACTUALIZAR MINIATURAS PRINCIPALES

    function actualizarMiniaturasPrincipales() {

        document.querySelectorAll('.miniatura').forEach((btn, i) => {

            btn.classList.toggle('border-orange-500', i === indiceActual);

            btn.classList.toggle('border-transparent', i !== indiceActual);

        });

    }


    // CONTADOR PRINCIPAL

    function actualizarContadorPrincipal() {

        const contador = document.getElementById('contador-principal');

        if (contador) {
            contador.textContent = `${indiceActual + 1} / ${FOTOS.length}`;
        }

    }


    // ABRIR GALERÍA

    function abrirGaleria() {

        if (FOTOS.length === 0) return;

        const lightbox = document.getElementById('lightbox');

        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');

        document.body.style.overflow = 'hidden';

        actualizarVisor();

    }


    // CERRAR GALERÍA

    function cerrarGaleria(e) {

        if (e && e.target.id !== 'lightbox') return;

        const lightbox = document.getElementById('lightbox');

        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');

        document.body.style.overflow = '';

    }


    // ACTUALIZAR VISOR

    function actualizarVisor() {

        const imagen = document.getElementById('lightbox-img');
        const contador = document.getElementById('contador-fotos');
        const miniaturas = document.getElementById('lightbox-miniaturas');

        imagen.style.opacity = '0';

        imagen.onload = () => {
            imagen.style.opacity = '1';
        };

        imagen.onerror = () => {
            imagen.style.opacity = '1';
        };

        imagen.src = FOTOS[indiceActual];

        contador.textContent = `${indiceActual + 1} / ${FOTOS.length}`;

        miniaturas.innerHTML = '';

        FOTOS.forEach((foto, i) => {

            const boton = document.createElement('button');

            boton.type = 'button';

            boton.className = `
                shrink-0 w-20 h-20 rounded-lg overflow-hidden
                border-2 transition-all duration-200
                ${i === indiceActual
                    ? 'border-orange-500 scale-105 opacity-100'
                    : 'border-transparent opacity-60 hover:opacity-100'}
            `;

            const img = document.createElement('img');

            img.src = foto;
            img.alt = `Fotografía ${i + 1}`;
            img.className = 'w-full h-full object-contain bg-white';

            boton.appendChild(img);

            boton.addEventListener('click', () => {

                indiceActual = i;

                actualizarVisor();

                seleccionarImagen(i);

            });

            miniaturas.appendChild(boton);

        });

    }


    // CAMBIAR FOTOGRAFÍA

    function cambiarImagen(direccion) {

        if (FOTOS.length <= 1) return;

        indiceActual =
            (indiceActual + direccion + FOTOS.length) % FOTOS.length;

        actualizarVisor();

        seleccionarImagen(indiceActual);

    }


    // TECLADO

    document.addEventListener('keydown', e => {

        const lightbox = document.getElementById('lightbox');

        if (lightbox.classList.contains('hidden')) return;

        if (e.key === 'Escape') cerrarGaleria();

        if (e.key === 'ArrowLeft') cambiarImagen(-1);

        if (e.key === 'ArrowRight') cambiarImagen(1);

    });


    // DESLIZAMIENTO EN MÓVILES

    let inicioX = 0;

    const visor = document.getElementById('lightbox-img');

    visor.addEventListener('touchstart', e => {

        inicioX = e.changedTouches[0].screenX;

    }, { passive: true });

    visor.addEventListener('touchend', e => {

        const finalX = e.changedTouches[0].screenX;

        const diferencia = finalX - inicioX;

        if (Math.abs(diferencia) > 50) {

            cambiarImagen(diferencia < 0 ? 1 : -1);

        }

    }, { passive: true });

</script>

</body>
</html>