<aside class="w-60 bg-slate-900 text-white min-h-screen flex flex-col shadow-xl">

        <!-- Logo -->
    <div class="p-6 border-b border-slate-700 text-center">

        <img src="{{ asset('imagenes/Bluerity Logo Blanco Transparente-Marca.png') }}"
            alt="Logo"
            class="w-20 mx-auto mb-3">

        <h1 class="text-lg font-bold">
            Prospección Ejecutiva
        </h1>

        <p class="text-xs text-slate-400 mt-1">
            Cyber Security
        </p>

    </div>

    <!-- Menú -->

    <nav class="flex-1 mt-6">

    <ul class="space-y-2 px-3">

        {{-- Dashboard --}}
        <li>
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.home class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Dashboard
                </span>

            </a>
        </li>

        {{-- Empresas --}}
        <li>
            <a href="/empresas"
            class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.building class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Empresas
                </span>

            </a>
        </li>

        {{-- Clientes --}}
        <li>
            <a href="/clientes"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.users class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Clientes
                </span>

            </a>
        </li>

        {{-- Proyectos --}}
        <li>
            <a href="/proyectos"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.clipboard class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Proyectos
                </span>

            </a>
        </li>

        {{-- Actividades --}}
        <li>
            <a href="/actividades"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.clipboard class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Actividades
                </span>

            </a>
        </li>

        {{-- Cronograma --}}
        <li>
            <a href="/cronograma"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.calendar class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Cronograma
                </span>

            </a>
        </li>

        {{--
            Los módulos Reportes, Usuarios y Configuración quedan temporalmente ocultos.
            Se conserva su navegación para habilitarla posteriormente.
        --}}
        @if (false)
        {{-- Reportes --}}
        <li>
            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.chart class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Reportes
                </span>

            </a>
        </li>

        {{-- Usuarios --}}
        <li>
            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.user class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Usuarios
                </span>

            </a>
        </li>

        {{-- Configuración --}}
        <li>
            <a href="#"
               class="flex items-center gap-3 rounded-lg px-4 py-3 hover:bg-blue-700 transition">

                <x-icons.cog class="w-5 h-5 flex-shrink-0"/>

                <span class="font-medium">
                    Configuración
                </span>

            </a>
        </li>
        @endif
    </ul>

</nav>

</aside>