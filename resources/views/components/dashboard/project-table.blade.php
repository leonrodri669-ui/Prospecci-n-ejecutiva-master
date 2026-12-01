@props([
    'title' => 'Resumen semanal',
    'resumen' => [],
])

@php
    $inicio = $resumen['inicio'] ?? null;
    $fin = $resumen['fin'] ?? null;
    $dias = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
@endphp

<x-ui.card>
    <div class="flex items-start justify-between gap-3 mb-5">
        <div>
            <h3 class="text-xl font-bold text-slate-800">
                {{ $title }}
            </h3>
            <p class="text-sm text-slate-500 mt-1">
                Registros creados durante la semana
                @if ($inicio && $fin)
                    · {{ $inicio->format('d/m') }} – {{ $fin->format('d/m/Y') }}
                @endif
            </p>
        </div>
        <x-icons.calendar class="w-6 h-6 text-slate-400 flex-shrink-0" />
    </div>

    <div class="flex flex-wrap items-end gap-x-6 gap-y-2 mb-5">
        <div class="flex items-baseline gap-2">
            <span class="text-4xl font-bold text-slate-800 tabular-nums">
                {{ $resumen['total'] ?? 0 }}
            </span>
            <span class="text-sm font-semibold text-slate-700">
                {{ ($resumen['total'] ?? 0) === 1 ? 'registro creado' : 'registros creados' }}
            </span>
        </div>
        <div class="text-sm text-slate-500">
            <span class="font-semibold text-blue-700">{{ $resumen['ciclos'] ?? 0 }}</span> ciclos automáticos
            <span class="mx-1">·</span>
            <span class="font-semibold text-emerald-700">{{ $resumen['manuales'] ?? 0 }}</span> actividades manuales
        </div>
    </div>

    <div class="grid grid-cols-7 gap-2">
        @foreach ($dias as $dia)
            @php
                $detalle = $resumen['dias'][$dia] ?? [
                    'total' => 0,
                    'ciclos' => 0,
                    'manuales' => 0,
                    'es_hoy' => false,
                ];
                $esHoy = (bool) ($detalle['es_hoy'] ?? false);
            @endphp

            <div class="rounded-lg border p-2 sm:p-3 text-center {{ $esHoy ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <p class="text-xs font-medium {{ $esHoy ? 'text-emerald-700' : 'text-slate-500' }}">
                    {{ $dia }}
                </p>
                <p class="mt-2 text-lg font-bold text-slate-800 tabular-nums">
                    {{ $detalle['total'] ?? 0 }}
                </p>
                <p class="mt-1 text-[10px] leading-4 text-slate-500 whitespace-nowrap">
                    <span class="text-blue-700">{{ $detalle['ciclos'] ?? 0 }}C</span>
                    <span class="mx-0.5">·</span>
                    <span class="text-emerald-700">{{ $detalle['manuales'] ?? 0 }}M</span>
                </p>
            </div>
        @endforeach
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            <span>Ciclos automáticos</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
            <span>Actividades manuales</span>
        </div>
    </div>

    <p class="mt-3 text-xs text-slate-500">
        Se utiliza la fecha de creación del registro, no la fecha programada. Cada ciclo automático cuenta una sola vez, aunque tenga tres fases.
    </p>
</x-ui.card>
