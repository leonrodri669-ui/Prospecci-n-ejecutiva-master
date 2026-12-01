@php

    $titulos = [

        'dashboard' => [
            'titulo' => 'Dashboard',
            'descripcion' => 'Bienvenido al sistema.'
        ],

        'empresas.*' => [
            'titulo' => 'Empresas',
            'descripcion' => 'Consulta y administra las empresas registradas.'
        ],

        'clientes.*' => [
            'titulo' => 'Clientes',
            'descripcion' => 'Consulta y administra los clientes registrados.'
        ],

        'proyectos.*' => [
            'titulo' => 'Proyectos',
            'descripcion' => 'Consulta y administra los proyectos registrados.'
        ],

        'actividades.*' => [
            'titulo' => 'Actividades',
            'descripcion' => 'Consulta y administra las actividades registradas.'
        ],

        'cronograma.*' => [
            'titulo' => 'Cronograma',
            'descripcion' => 'Visualiza las actividades programadas.'
        ],

    ];

    $tituloActual = 'Dashboard';
    $descripcionActual = 'Bienvenido al sistema.';

    foreach ($titulos as $ruta => $datos) {

        if (request()->routeIs($ruta)) {

            $tituloActual = $datos['titulo'];
            $descripcionActual = $datos['descripcion'];

            break;
        }

    }

@endphp


<div class="flex items-center justify-between px-8 py-4">

    <!-- Título dinámico -->

    <div>

        <h2 class="text-2xl font-bold text-slate-800">

            {{ $tituloActual }}

        </h2>

        <p class="text-sm text-slate-500">

            {{ $descripcionActual }}

        </p>

    </div>


    <!-- Usuario -->

    <div class="flex items-center gap-6">


    <!-- Centro de notificaciones -->

    <div
        x-data="{
            open: false,
            loading: false,
            processingId: null,
            unreadCount: 0,
            items: [],
            error: '',

            async cargar() {
                if (this.loading) return;

                this.loading = true;
                this.error = '';

                try {
                    const response = await fetch(
                        '{{ route('notificaciones.web.datos') }}?per_page=8',
                        {
                            method: 'GET',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('No se pudieron consultar las notificaciones.');
                    }

                    const resultado = await response.json();

                    this.items = resultado.data || [];
                    this.unreadCount = Number(resultado.unread_count || 0);

                } catch (e) {
                    this.error = e.message;
                } finally {
                    this.loading = false;
                }
            },

            async marcarLeida(item) {
                if (item.is_read || this.processingId !== null) return;

                this.processingId = item.id;
                this.error = '';

                try {
                    const url = '{{ route('notificaciones.web.leer', ['notificacion' => '__ID__']) }}'
                        .replace('__ID__', encodeURIComponent(item.id));

                    const response = await fetch(url, {
                        method: 'PATCH',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    const resultado = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            resultado.message || 'No se pudo actualizar la notificación.'
                        );
                    }

                    item.is_read = true;
                    item.read_at = new Date().toISOString();

                    this.unreadCount = Number(
                        resultado.unread_count ?? Math.max(0, this.unreadCount - 1)
                    );

                } catch (e) {
                    this.error = e.message;
                } finally {
                    this.processingId = null;
                }
            },

            async marcarTodasLeidas() {
                if (this.unreadCount === 0 || this.processingId !== null) return;

                this.processingId = 'all';
                this.error = '';

                try {
                    const response = await fetch(
                        '{{ route('notificaciones.web.leer-todas') }}',
                        {
                            method: 'PATCH',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        }
                    );

                    const resultado = await response.json();

                    if (!response.ok) {
                        throw new Error(
                            resultado.message || 'No se pudieron actualizar las notificaciones.'
                        );
                    }

                    this.items.forEach(item => {
                        item.is_read = true;
                    });

                    this.unreadCount = 0;

                } catch (e) {
                    this.error = e.message;
                } finally {
                    this.processingId = null;
                }
            },

            fechaLegible(fecha) {
                if (!fecha) return '';

                const date = new Date(fecha);

                if (Number.isNaN(date.getTime())) return '';

                return date.toLocaleString('es-MX', {
                    day: '2-digit',
                    month: 'short',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            },

            urlSegura(url) {
                return typeof url === 'string'
                    && url.startsWith('/')
                    && !url.startsWith('//');
            }
        }"
        x-init="cargar()"
        @click.outside="open = false"
        @keydown.escape.window="open = false"
        class="relative">

        <!-- Botón de campana -->

        <button
            type="button"
            @click="open = !open; if (open) cargar()"
            class="relative flex items-center justify-center rounded-full p-2 hover:bg-slate-100 transition focus:outline-none"
            aria-label="Abrir notificaciones"
            :aria-expanded="open.toString()">

            <x-icons.bell class="w-6 h-6 text-amber-500"/>

            <!-- Contador de no leídas -->

            <span
                x-cloak
                x-show="unreadCount > 0"
                x-text="unreadCount > 99 ? '99+' : unreadCount"
                class="absolute -top-0.5 -right-0.5 min-w-4 h-4 px-1 flex items-center justify-center rounded-full bg-red-600 text-white text-[10px] font-bold ring-2 ring-white">
            </span>

        </button>


        <!-- Panel desplegable -->

        <div
            x-cloak
            x-show="open"
            x-transition.origin.top.right
            class="absolute right-0 top-full mt-3 w-[min(92vw,400px)] bg-white rounded-xl border border-slate-200 shadow-xl z-50 overflow-hidden"
            @click.stop>

            <!-- Encabezado -->

            <div class="flex items-center justify-between px-4 py-4 border-b border-slate-100">

                <div>
                    <h3 class="text-base font-bold text-slate-800">
                        Notificaciones
                    </h3>

                    <p class="text-xs text-slate-500 mt-1">
                        Tienes
                        <span x-text="unreadCount"></span>
                        sin leer
                    </p>
                </div>

                <button
                    type="button"
                    @click="cargar()"
                    :disabled="loading"
                    class="text-xs text-blue-700 hover:text-blue-900 font-semibold disabled:opacity-50">

                    Actualizar

                </button>

            </div>


            <!-- Marcar todas como leídas -->

            <div
                x-show="unreadCount > 0"
                class="px-4 py-2 border-b border-slate-100 bg-slate-50">

                <button
                    type="button"
                    @click="marcarTodasLeidas()"
                    :disabled="processingId !== null"
                    class="text-xs font-semibold text-blue-700 hover:text-blue-900 disabled:opacity-50">

                    Marcar todas como leídas

                </button>

            </div>


            <!-- Cargando -->

            <div
                x-show="loading"
                class="px-5 py-8 text-center text-sm text-slate-500">

                Cargando notificaciones...

            </div>


            <!-- Error -->

            <div
                x-show="error"
                x-text="error"
                class="px-4 py-3 text-sm text-red-600 bg-red-50">
            </div>


            <!-- Lista de notificaciones -->

            <div
                x-show="!loading"
                class="max-h-[380px] overflow-y-auto divide-y divide-slate-100">

                <template x-for="item in items" :key="item.id">

                    <div
                        class="px-4 py-4 transition hover:bg-slate-50"
                        :class="item.is_read ? 'bg-white' : 'bg-blue-50/60'">

                        <div class="flex items-start gap-3">

                            <!-- Indicador visual -->

                            <div class="pt-1.5 shrink-0">

                                <span
                                    class="block w-2.5 h-2.5 rounded-full"
                                    :class="item.is_read ? 'bg-slate-300' : 'bg-blue-600'">
                                </span>

                            </div>


                            <!-- Información -->

                            <div class="min-w-0 flex-1">

                                <div class="flex items-start justify-between gap-2">

                                    <h4
                                        class="text-sm text-slate-800"
                                        :class="item.is_read ? 'font-medium' : 'font-bold'"
                                        x-text="item.title">
                                    </h4>

                                    <span
                                        x-show="!item.is_read"
                                        class="shrink-0 text-[10px] font-semibold text-blue-700 bg-blue-100 rounded-full px-2 py-1">

                                        Nueva

                                    </span>

                                </div>

                                <p
                                    class="text-xs text-slate-600 mt-1 leading-relaxed"
                                    x-text="item.message">
                                </p>

                                <p
                                    class="text-[11px] text-slate-400 mt-2"
                                    x-text="fechaLegible(item.created_at)">
                                </p>


                                <!-- Acciones -->

                                <div class="flex items-center gap-3 mt-3">

                                    <button
                                        x-show="!item.is_read"
                                        type="button"
                                        @click="marcarLeida(item)"
                                        :disabled="processingId !== null"
                                        class="text-xs font-semibold text-blue-700 hover:text-blue-900 disabled:opacity-50">

                                        Marcar como leída

                                    </button>

                                    <span
                                        x-show="item.is_read"
                                        class="text-xs text-slate-400">

                                        Leída

                                    </span>

                                    <template x-if="urlSegura(item.url)">

                                        <a
                                            :href="item.url"
                                            class="text-xs font-semibold text-blue-700 hover:text-blue-900">

                                            Abrir

                                        </a>

                                    </template>

                                </div>

                            </div>

                        </div>

                    </div>

                </template>


                <!-- Sin notificaciones -->

                <div
                    x-show="!loading && items.length === 0 && !error"
                    class="px-5 py-10 text-center">

                    <div class="text-3xl mb-3">
                        🔔
                    </div>

                    <p class="text-sm font-semibold text-slate-700">
                        No tienes notificaciones
                    </p>

                    <p class="text-xs text-slate-500 mt-1">
                        Aquí aparecerán los avisos de tu operación.
                    </p>

                </div>

            </div>


            <!-- Pie del panel -->

            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50 text-center">

                <a
                    href="{{ route('notificaciones.web.index') }}"
                    class="text-xs font-semibold text-blue-700 hover:text-blue-900">

                    Ver todas las notificaciones

                </a>

            </div>

        </div>

    </div>



        <!-- Usuario / Menú -->

        <div
            x-data="{ open: false }"
            class="relative">

            <!-- Botón del usuario -->

            <button
                type="button"
                @click="open = !open"
                @click.outside="open = false"
                class="flex items-center gap-3 rounded-lg px-2 py-1.5 hover:bg-slate-100 transition focus:outline-none">

                <!-- Avatar -->

                <div
                    class="w-10 h-10 rounded-full bg-blue-700 text-white flex items-center justify-center font-bold">

                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                </div>

                <!-- Nombre y rol -->

                <div class="text-left">

                    <p class="font-semibold text-slate-800">

                        {{ Auth::user()->name }}

                    </p>

                    <p class="text-xs text-slate-500">

                        {{ Auth::user()->esAdministrador() ? 'Administrador' : 'Consultor' }}

                    </p>

                </div>

                <!-- Flecha -->

                <svg
                    class="w-4 h-4 text-slate-400 transition-transform duration-200"
                    :class="{ 'rotate-180': open }"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="m19 9-7 7-7-7"/>

                </svg>

            </button>


            <!-- Dropdown -->

            <div
                x-show="open"
                x-transition
                @click.outside="open = false"
                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-2 z-50"
                style="display: none;">

                <!-- Perfil -->

                <a
                    href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition">

                    <svg
                        class="w-5 h-5 text-slate-500"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75a17.933 17.933 0 0 1-7.5-1.632Z"/>

                    </svg>

                    <span>Perfil</span>

                </a>


                <!-- Separador -->

                <div class="border-t border-slate-100 my-1"></div>


                <!-- Cerrar sesión -->

                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition">

                        <svg
                            class="w-5 h-5"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3H9m0 0 3-3m-3 3 3 3"/>

                        </svg>

                        <span>Cerrar sesión</span>

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>