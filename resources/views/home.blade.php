<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jorge Andrés Gómez | Desarrollador Web</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('images/perfil.png') }}">
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    <!-- Navegación -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <nav class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-xl text-slate-900">Jorge<span class="text-indigo-600">.dev</span></a>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Disponible para nuevas oportunidades laborales
                </span>
            <div class="space-x-6 text-sm font-medium text-slate-600">                
                <a href="#sobre-mi" class="hover:text-indigo-600">Sobre mí</a>
                <a href="{{ route('projects') }}" class="hover:text-indigo-600">Proyectos</a>
                <a href="#contacto" class="hover:text-indigo-600">Contacto</a>                
            </div>
        </nav>
    </header>

    <!-- 1. Hero -->
    <section class="py-20 max-w-5xl mx-auto px-6">    
    <div class="flex flex-col-reverse md:flex-row items-center justify-between gap-10">
        
        <!-- Bloque izquierdo: presentación -->
        <div class="flex-1 text-left">
            <p class="text-indigo-600 font-medium mb-2">Hola, mi nombre es</p>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-3">
                Jorge Andrés Gómez.
            </h1>
            <h2 class="text-2xl md:text-3xl font-bold text-slate-500 mb-6">
                Desarrollo de Software, Datos e Infraestructura.
            </h2>
            <p class="text-slate-600 max-w-xl mb-8">
                Construyo software, estructuro datos y entiendo la infraestructura que los conecta.
            </p>
            
            <!-- Botones juntos a la izquierda -->
            <div class="flex flex-wrap items-center gap-4">
                <a href="#proyectos" class="px-6 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition">
                    Ver proyectos
                </a>
                <a href="{{ asset('docs/CV-Jorge-Andres-Gomez.pdf') }}" download="CV-Jorge-Andres-Gomez.pdf"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Descargar CV
            </a>
            </div>
        </div>

        <!-- Foto perfil -->
        <div class="shrink-0">
            <img src="{{ asset('images/Foto_Hoja_vida.jpeg') }}" 
                    alt="Jorge Andrés Gómez" 
                    style="width: 260px; height: 320px; object-fit: cover; object-position: center top;"
                    class="rounded-2xl shadow-md border border-slate-200">
        </div>

    </div>
</section>

    <!-- 2. Tecnologías -->
    <section class="bg-white border-y border-slate-200 py-14">
        <div class="max-w-5xl mx-auto px-6">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-6">Tecnologías principales</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-5 rounded-xl border border-slate-200 bg-white">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Desarrollo Web</h3>
            <p class="text-sm text-slate-600">Desarrollo web (Laravel, JavaScript, Tailwind) </p>
        </div>

        <div class="p-5 rounded-xl border border-slate-200 bg-white">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Bases de Datos</h3>
            <p class="text-sm text-slate-600">MYSQL, diseño relacional, consultas y análisis SQL.</p>
        </div>

        <div class="p-5 rounded-xl border border-slate-200 bg-white">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Automatización & IA</h3>
            <p class="text-sm text-slate-600">Flujos automatizados, integración de APIs de IA, optimización de procesos.</p>
        </div>

        <div class="p-5 rounded-xl border border-slate-200 bg-white">
            <h3 class="text-sm font-bold text-slate-900 mb-2">Infraestructura</h3>
            <p class="text-sm text-slate-600">AWS, Linux & Redes (Cisco CCNA / fundamentos deCiberseguridad).</p>
        </div>
        </div>
        </div>
    </section>

    <!-- 3. Sobre mí -->
    <section id="sobre-mi" class="max-w-5xl mx-auto px-6 py-20">
        <h3 class="text-2xl font-bold text-slate-900 mb-4">Sobre mí</h3>
        <p class="text-slate-600 leading-relaxed max-w-3xl">
            Me enfoco en construir soluciones digitales funcionales de principio a fin: desde el modelado de datos y la lógica del servidor en Python, Java o entornos web, hasta su despliegue en infraestructura cloud (AWS) y redes. Además, integro flujos de automatización e inteligencia artificial para optimizar procesos y llevar cada proyecto más allá de una simple interfaz.
        </p>
    </section>
    <section id="proyectos" class="py-20 max-w-5xl mx-auto px-6 border-t border-slate-100">
    <!-- Encabezado con enlace directo a tu perfil de GitHub -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 mb-3">Proyectos y Repositorios</h2>
            <p class="text-slate-600 max-w-xl">
                Selección de prácticas y soluciones desarrolladas en software, automatización e infraestructura. El código fuente completo está disponible en mi GitHub.
            </p>
        </div>

        <a href="https://github.com/Jandres1112" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition shrink-0">
            <!-- Ícono SVG de GitHub -->
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
            Ver perfil en GitHub
        </a>
    </div>

    <!-- Cuadrícula de repositorios destacados -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Repositorio 1 -->
        <article class="flex flex-col justify-between p-6 rounded-2xl border border-slate-200 bg-white hover:border-indigo-200 hover:shadow-sm transition">
            <div>
                <span class="inline-block text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full mb-4">
                    Web & Base de Datos
                </span>
                <h3 class="text-lg font-bold text-slate-900 mb-2">
                    Portafolio Profesional & Gestión
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-6">
                    Aplicación web desarrollada con Laravel y Tailwind CSS, estructurada bajo arquitectura limpia y lista para despliegue en entornos Linux/Cloud.
                </p>
            </div>

            <div>
                <div class="flex flex-wrap gap-2 mb-5">
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">Laravel</span>
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">PHP 8</span>
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">Tailwind</span>
                </div>
                <a href="" target="_blank" rel="noopener noreferrer"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">
                    Ver repositorio →
                </a>
            </div>
        </article>

        <!-- Repositorio 2 -->
        <article class="flex flex-col justify-between p-6 rounded-2xl border border-slate-200 bg-white hover:border-indigo-200 hover:shadow-sm transition">
            <div>
                <span class="inline-block text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full mb-4">
                    Python & Automatización
                </span>
                <h3 class="text-lg font-bold text-slate-900 mb-2">
                    Scripts de Automatización y Datos
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-6">
                    Herramientas en Python para automatizar tareas operativas, procesar archivos y conectar consultas SQL o APIs externas.
                </p>
            </div>

            <div>
                <div class="flex flex-wrap gap-2 mb-5">
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">Python</span>
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">MySQL</span>
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">APIs</span>
                </div>
                <a href="https://github.com/Jandres1112/monitor_criticidad_atm.git" target="_blank" rel="noopener noreferrer"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">
                    Ver repositorio →
                </a>
            </div>
        </article>

        <!-- Repositorio 3 -->
        <article class="flex flex-col justify-between p-6 rounded-2xl border border-slate-200 bg-white hover:border-indigo-200 hover:shadow-sm transition">
            <div>
                <span class="inline-block text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full mb-4">
                    Redes, Cloud & Seguridad
                </span>
                <h3 class="text-lg font-bold text-slate-900 mb-2">
                    Laboratorios CCNA, AWS y Ciberseguridad
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-6">
                    Documentación técnica, topologías de red (Cisco), prácticas de infraestructura en AWS y análisis básico de seguridad.
                </p>
            </div>

            <div>
                <div class="flex flex-wrap gap-2 mb-5">
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">Cisco CCNA</span>
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">AWS</span>
                    <span class="text-xs font-medium px-2.5 py-1 bg-slate-100 text-slate-700 rounded">Linux</span>
                </div>
                <a href="https://github.com/TU-USUARIO/TU-REPO-3" target="_blank" rel="noopener noreferrer"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition">
                    Ver repositorio →
                </a>
            </div>
        </article>

    </div>
<section id="trayectoria" class="py-20 max-w-5xl mx-auto px-6 border-t border-slate-100">
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-slate-900 mb-3">Trayectoria y Formación</h2>
        <p class="text-slate-600 max-w-2xl">
            Combinación de experiencia práctica resolviendo incidencias en entornos reales y actualización técnica continua en desarrollo, nube y seguridad.
        </p>
    </div>

    <!-- Contenedor de 2 columnas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        <!-- COLUMNA IZQUIERDA: Experiencia -->
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-indigo-600 mb-6">
                Experiencia Profesional
            </h3>

            <div class="relative border-l-2 border-slate-200 pl-6 space-y-8">
                
                <!-- Rol Actual (Soporte Técnico reenfocado a valor técnico) -->
                <div class="relative">
                    <!-- Punto de la línea de tiempo -->
                    <span class="absolute -left-[31px] top-1.5 w-3.5 h-3.5 rounded-full bg-indigo-600 ring-4 ring-white"></span>
                    
                    <span class="text-xs font-semibold text-slate-500">Actualidad</span>
                    <h4 class="text-base font-bold text-slate-900 mt-0.5">
                        Especialista / Analista de Soporte Técnico TI
                    </h4>
                    <p class="text-sm font-medium text-slate-500 mb-3">
                        Operaciones, Redes y Continuidad de Servicios
                    </p>
                    <ul class="text-sm text-slate-600 space-y-2 list-disc list-inside leading-relaxed">
                        <li>Diagnóstico y resolución de incidencias críticas de hardware, software y conectividad en producción.</li>
                        <li>Administración básica de redes, direccionamiento IP, entornos Linux/Windows y control de activos.</li>
                        <li>Documentación de fallos y optimización de procesos operativos mediante scripts y automatización.</li>
                    </ul>
                </div>

                <!-- Bloque de Proyectos / Práctica Técnica -->
                <div class="relative">
                    <span class="absolute -left-[31px] top-1.5 w-3.5 h-3.5 rounded-full bg-slate-300 ring-4 ring-white"></span>
                    
                    <span class="text-xs font-semibold text-slate-500">Enfoque Actual</span>
                    <h4 class="text-base font-bold text-slate-900 mt-0.5">
                        Desarrollo de Software, Cloud y Ciberseguridad
                    </h4>
                    <p class="text-sm font-medium text-slate-500 mb-3">
                        Proyectos Académicos y Laboratorios Prácticos
                    </p>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Construcción de aplicaciones web (Laravel, Python, Java), modelado en MySQL, despliegue de laboratorios en AWS y análisis de seguridad defensiva bajo estándares Cisco.
                    </p>
                </div>

            </div>
        </div>

        <!-- COLUMNA DERECHA: Formación y Certificaciones -->
        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-indigo-600 mb-6">
                Formación y Certificaciones
            </h3>

            <div class="space-y-4">

                <!-- Item 1: Ciberseguridad (En curso) -->
                <div class="p-4 rounded-xl border border-indigo-100 bg-indigo-50/40">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h4 class="text-sm font-bold text-slate-900">
                            Ruta Analista Junior de Ciberseguridad
                        </h4>
                        <span class="text-xs font-semibold text-indigo-700 bg-indigo-100 px-2.5 py-0.5 rounded-full shrink-0">
                            En curso
                        </span>
                    </div>
                    <p class="text-xs font-medium text-slate-600">
                        Cisco Networking Academy
                    </p>
                </div>

                <!-- Item 2: Carrera Universitaria -->
                <div class="p-4 rounded-xl border border-slate-200 bg-white">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h4 class="text-sm font-bold text-slate-900">
                            Desarrollo de Software y Datos
                        </h4>
                        <span class="text-xs font-medium text-slate-500 shrink-0">
                            Formación Superior
                        </span>
                    </div>
                    <p class="text-xs text-slate-600">
                        Ingeniería / Tecnología en Software, Bases de Datos e Infraestructura
                    </p>
                </div>

                <!-- Item 3: Cisco CCNA -->
                <div class="p-4 rounded-xl border border-slate-200 bg-white">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h4 class="text-sm font-bold text-slate-900">
                            Redes de Datos — Cisco CCNA
                        </h4>
                        <span class="text-xs font-medium text-slate-500 shrink-0">
                            Cisco NetAcad
                        </span>
                    </div>
                    <p class="text-xs text-slate-600">
                        Routing, switching, direccionamiento IPv4/IPv6 y seguridad de red.
                    </p>
                </div>

                <!-- Item 4: Cloud & Automatización -->
                <div class="p-4 rounded-xl border border-slate-200 bg-white">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h4 class="text-sm font-bold text-slate-900">
                            Fundamentos Cloud (AWS) e IA Aplicada
                        </h4>
                        <span class="text-xs font-medium text-slate-500 shrink-0">
                            Formación Continua
                        </span>
                    </div>
                    <p class="text-xs text-slate-600">
                        Despliegue de instancias, redes virtuales, automatización con Python y APIs.
                    </p>
                </div>

            </div>
        </div>

    </div>
</section>
</section>

    <!-- 4. Contacto / Footer -->
    <footer id="contacto" class="bg-slate-900 text-slate-300 py-16">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h3 class="text-2xl font-bold text-white mb-3">¿Trabajamos juntos?</h3>
            <p class="text-slate-400 mb-6">Estoy abierto a nuevas oportunidades, colaboraciones o proyectos freelance.</p>
            <a href="mailto:tu-correo@ejemplo.com" class="inline-block px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-500 transition">
                Enviar un correo
            </a>
            <div class="mt-8 flex justify-center space-x-6 text-sm text-slate-400">
                <a href="https://github.com/Jandres1112" target="_blank" class="hover:text-white">GitHub</a>
                <a href="https://www.linkedin.com/in/jorge-andrés-gomez-vasco" target="_blank" class="hover:text-white">LinkedIn</a>
            </div>
        </div>
    </footer>

</body>
</html>