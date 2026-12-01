
@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    {{-- Encabezado --}}
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Centro de notificaciones
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Consulta y administra los avisos de tu operación.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">

            @if($noLeidas > 0)
                <form
                    action="{{ route('notificaciones.web.leer-todas') }}"
                    method="POST"
                    data-notification-action>

                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg border border-blue-200 text-blue-700 hover:bg-blue-50 text-sm font-semibold transition">

                        Marcar todas como leídas

                    </button>

                </form>
            @endif

            @if($leidas > 0)
                <form
                    action="{{ route('notificaciones.web.eliminar-leidas') }}"
                    method="POST"
                    data-notification-action
                    data-confirm="¿Deseas eliminar todas las notificaciones que ya fueron leídas?">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-sm font-semibold transition">

                        Limpiar leídas

                    </button>

                </form>
            @endif

        </div>

    </div>


    {{-- Resumen --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">

            <p class="text-sm text-slate-500">
                Total de notificaciones
            </p>

            <p class="text-3xl font-bold text-slate-800 mt-2">
                {{ $totalNotificaciones }}
            </p>

        </div>


        <div class="bg-white border border-blue-100 rounded-xl p-5 shadow-sm">

            <p class="text-sm text-slate-500">
                Sin leer
            </p>

            <p class="text-3xl font-bold text-blue-700 mt-2">
                {{ $noLeidas }}
            </p>

        </div>


        <div class="bg-white border border-emerald-100 rounded-xl p-5 shadow-sm">

            <p class="text-sm text-slate-500">
                Leídas
            </p>

            <p class="text-3xl font-bold text-emerald-600 mt-2">
                {{ $leidas }}
            </p>

        </div>

    </div>


    {{-- Filtros y búsqueda --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-100">

            <h2 class="font-semibold text-slate-800">
                Filtros de notificaciones
            </h2>

            <p class="text-xs text-slate-500 mt-1">
                Busca avisos y filtra por su estado de lectura.
            </p>

        </div>


        <form
            action="{{ route('notificaciones.web.index') }}"
            method="GET"
            class="p-5">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="md:col-span-2">

                    <label
                        for="buscar"
                        class="block text-sm font-medium text-slate-700 mb-2">

                        Buscar notificación

                    </label>

                    <input
                        type="search"
                        name="buscar"
                        id="buscar"
                        value="{{ $busqueda }}"
                        placeholder="Buscar por título o mensaje..."
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

                </div>


                <div>

                    <label
                        for="estado"
                        class="block text-sm font-medium text-slate-700 mb-2">

                        Estado

                    </label>

                    <select
                        name="estado"
                        id="estado"
                        class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">

                        <option value="todas" @selected($estado === 'todas')>
                            Todas
                        </option>

                        <option value="no_leidas" @selected($estado === 'no_leidas')>
                            No leídas
                        </option>

                        <option value="leidas" @selected($estado === 'leidas')>
                            Leídas
                        </option>

                    </select>

                </div>

            </div>


            <div class="flex flex-wrap justify-end gap-2 mt-5">

                <a
                    href="{{ route('notificaciones.web.index') }}"
                    class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm transition">

                    Limpiar filtros

                </a>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-sm font-semibold transition">

                    Aplicar filtros

                </button>

            </div>

        </form>

    </div>


    {{-- Resultados --}}
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap justify-between items-center gap-2">

            <div>

                <h2 class="font-semibold text-slate-800">
                    Historial de notificaciones
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    {{ $notificaciones->total() }}
                    resultado(s) encontrado(s).
                </p>

            </div>

            <span class="text-xs text-slate-500">
                Página {{ $notificaciones->currentPage() }}
                de {{ max(1, $notificaciones->lastPage()) }}
            </span>

        </div>


        <div class="divide-y divide-slate-100">

            @forelse($notificaciones as $notificacion)

                @php
                    $datos = $notificacion->data ?? [];

                    $titulo = $datos['titulo'] ?? 'Notificación';
                    $mensaje = $datos['mensaje'] ?? '';
                    $categoria = $datos['categoria'] ?? 'sistema';
                    $prioridad = strtolower($datos['prioridad'] ?? 'normal');
                    $url = $datos['url'] ?? null;

                    $prioridadClase = match($prioridad) {
                        'alta', 'urgente' => 'bg-red-100 text-red-700',
                        'baja' => 'bg-slate-100 text-slate-600',
                        default => 'bg-blue-100 text-blue-700',
                    };
                @endphp


                <div
                    class="p-5 hover:bg-slate-50/70 transition
                    {{ $notificacion->read_at === null ? 'bg-blue-50/40' : 'bg-white' }}">

                    <div class="flex flex-col sm:flex-row sm:items-start gap-4">

                        {{-- Indicador --}}
                        <div class="pt-1 shrink-0">

                            <span
                                class="block w-3 h-3 rounded-full
                                {{ $notificacion->read_at === null ? 'bg-blue-600' : 'bg-slate-300' }}">
                            </span>

                        </div>


                        {{-- Contenido --}}
                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h3 class="font-semibold text-slate-800">
                                    {{ $titulo }}
                                </h3>

                                @if($notificacion->read_at === null)
                                    <span class="text-[10px] font-bold rounded-full px-2.5 py-1 bg-blue-100 text-blue-700">
                                        NUEVA
                                    </span>
                                @else
                                    <span class="text-[10px] font-bold rounded-full px-2.5 py-1 bg-slate-100 text-slate-500">
                                        LEÍDA
                                    </span>
                                @endif


                                <span class="text-[10px] font-semibold rounded-full px-2.5 py-1 {{ $prioridadClase }}">
                                    {{ ucfirst($prioridad) }}
                                </span>

                            </div>


                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                                {{ $mensaje }}
                            </p>


                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-xs text-slate-500">

                                <span>
                                    Categoría:
                                    <strong class="font-medium text-slate-700">
                                        {{ ucfirst($categoria) }}
                                    </strong>
                                </span>

                                <span>
                                    Recibida:
                                    {{ $notificacion->created_at?->format('d/m/Y H:i') ?? 'Sin fecha' }}
                                </span>

                                @if($notificacion->read_at)
                                    <span>
                                        Leída:
                                        {{ $notificacion->read_at->format('d/m/Y H:i') }}
                                    </span>
                                @endif

                            </div>


                            {{-- Acciones --}}
                            <div class="flex flex-wrap items-center gap-4 mt-4">

                                @if($notificacion->read_at === null)

                                    <form
                                        action="{{ route('notificaciones.web.leer', ['notificacion' => $notificacion->id]) }}"
                                        method="POST"
                                        data-notification-action>

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="text-xs font-semibold text-blue-700 hover:text-blue-900">

                                            Marcar como leída

                                        </button>

                                    </form>

                                @endif


                                @if(is_string($url) && str_starts_with($url, '/') && !str_starts_with($url, '//'))

                                    <a
                                        href="{{ $url }}"
                                        class="text-xs font-semibold text-blue-700 hover:text-blue-900">

                                        Abrir registro

                                    </a>

                                @endif


                                <form
                                    action="{{ route('notificaciones.web.eliminar', ['notificacion' => $notificacion->id]) }}"
                                    method="POST"
                                    data-notification-action
                                    data-confirm="¿Deseas eliminar esta notificación?">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="text-xs font-semibold text-red-600 hover:text-red-800">

                                        Eliminar

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>


            @empty

                <div class="py-16 px-5 text-center">

                    <div class="text-4xl mb-4">
                        🔔
                    </div>

                    <h3 class="font-semibold text-slate-700">
                        No se encontraron notificaciones
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Prueba cambiando los filtros o realiza una nueva búsqueda.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- Paginación --}}
        @if($notificaciones->hasPages())

            <div class="px-5 py-4 border-t border-slate-100">

                {{ $notificaciones->links() }}

            </div>

        @endif

    </div>

</div>


{{-- Acciones sin abandonar la página --}}
<script>
document.addEventListener('submit', async function (event) {

    const form = event.target.closest('form[data-notification-action]');

    if (!form) {
        return;
    }

    event.preventDefault();

    const confirmation = form.dataset.confirm;

    if (confirmation && !window.confirm(confirmation)) {
        return;
    }

    const button = event.submitter || form.querySelector('button[type="submit"]');

    if (button) {
        button.disabled = true;
        button.classList.add('opacity-50', 'cursor-not-allowed');
    }

    try {

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        const response = await fetch(form.action, {
            method: 'POST',
            credentials: 'same-origin',

            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken || ''
            },

            body: new FormData(form)
        });

        const resultado = await response.json();

        if (!response.ok || !resultado.success) {
            throw new Error(
                resultado.message || 'No se pudo completar la operación.'
            );
        }

        window.location.reload();

    } catch (error) {

        window.alert(error.message);

        if (button) {
            button.disabled = false;
            button.classList.remove('opacity-50', 'cursor-not-allowed');
        }

    }

});
</script>

@endsection
