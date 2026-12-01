<x-ui.card>

    <div class="mb-6">

        <h3 class="text-xl font-bold text-slate-800">
            Accesos rápidos
        </h3>

        <p class="text-sm text-slate-500 mt-1">
            Acciones frecuentes del sistema
        </p>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        {{-- NUEVA EMPRESA --}}
        <a href="{{ route('empresas.create') }}"
           class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 hover:border-blue-500 hover:bg-blue-50 transition">

            <div class="flex items-center justify-center w-11 h-11 rounded-lg bg-blue-100 text-blue-700">
                <x-icons.plus class="w-6 h-6"/>
            </div>

            <div class="flex-1">

                <p class="font-semibold text-slate-700">
                    Nueva empresa
                </p>

                <p class="text-xs text-slate-500">
                    Registrar empresa
                </p>

            </div>

            <x-icons.arrow-right
                class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition"/>

        </a>


        {{-- NUEVO CLIENTE --}}
        <a href="{{ route('clientes.create') }}"
           class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 hover:border-blue-500 hover:bg-blue-50 transition">

            <div class="flex items-center justify-center w-11 h-11 rounded-lg bg-blue-100 text-blue-700">
                <x-icons.plus class="w-6 h-6"/>
            </div>

            <div class="flex-1">

                <p class="font-semibold text-slate-700">
                    Nuevo cliente
                </p>

                <p class="text-xs text-slate-500">
                    Registrar cliente
                </p>

            </div>

            <x-icons.arrow-right
                class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition"/>

        </a>


        {{-- NUEVO PROYECTO --}}
        <a href="{{ route('proyectos.create') }}"
           class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 hover:border-blue-500 hover:bg-blue-50 transition">

            <div class="flex items-center justify-center w-11 h-11 rounded-lg bg-blue-100 text-blue-700">
                <x-icons.plus class="w-6 h-6"/>
            </div>

            <div class="flex-1">

                <p class="font-semibold text-slate-700">
                    Nuevo proyecto
                </p>

                <p class="text-xs text-slate-500">
                    Crear proyecto
                </p>

            </div>

            <x-icons.arrow-right
                class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition"/>

        </a>


        {{-- NUEVA ACTIVIDAD --}}
        <a href="{{ route('actividades.create') }}"
           class="group flex items-center gap-4 rounded-xl border border-slate-200 p-4 hover:border-blue-500 hover:bg-blue-50 transition">

            <div class="flex items-center justify-center w-11 h-11 rounded-lg bg-blue-100 text-blue-700">
                <x-icons.plus class="w-6 h-6"/>
            </div>

            <div class="flex-1">

                <p class="font-semibold text-slate-700">
                    Nueva actividad
                </p>

                <p class="text-xs text-slate-500">
                    Programar actividad
                </p>

            </div>

            <x-icons.arrow-right
                class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition"/>

        </a>

    </div>

</x-ui.card>