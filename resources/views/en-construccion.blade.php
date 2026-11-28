<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sección en Construcción | Jorge Andrés Gómez</title>    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- Barra superior mínima -->
    <header class="w-full max-w-5xl mx-auto px-6 py-6 flex items-center justify-between">
        <a href="{{ url('/') }}" class="text-sm font-bold tracking-tight text-slate-900">
            Jorge Gómez<span class="text-indigo-600">.dev</span>
        </a>
        <a href="{{ url('/') }}" class="text-xs font-medium text-slate-500 hover:text-indigo-600 transition">
            ← Volver al inicio
        </a>
    </header>

    <!-- Contenido central -->
    <main class="max-w-xl mx-auto px-6 py-16 text-center">
        <!-- Badge de estado -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
            En desarrollo
        </div>

        <!-- Ícono técnico -->
        <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-center text-indigo-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
            </svg>
        </div>

        <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-3">
            Sección en construcción
        </h1>

        <p class="text-sm md:text-base text-slate-600 leading-relaxed mb-8">
            Estoy documentando los repositorios y preparando esta sección de mi portafolio. Mientras tanto, puedes volver a la página principal o descargar mi hoja de vida actualizada.
        </p>

        <!-- Botones de acción -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ url('/') }}"
               class="w-full sm:w-auto px-6 py-3 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition">
                Volver al portafolio
            </a>

            <a href="{{ asset('docs/CV-Jorge-Andres-Gomez.pdf') }}" download="CV-Jorge-Andres-Gomez.pdf"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Descargar CV
            </a>
        </div>
    </main>

    <!-- Pie de página -->
    <footer class="w-full max-w-5xl mx-auto px-6 py-6 text-center text-xs text-slate-400">
        © {{ date('Y') }} Jorge Andrés Gómez Vasco · Medellín, Colombia
    </footer>

</body>
</html>