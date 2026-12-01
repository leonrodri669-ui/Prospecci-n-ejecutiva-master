@props([
    'title' => 'Actividad reciente',
    'actividades' => collect()
])

<x-ui.card>

    <div class="flex items-center justify-between mb-6">

        <div>
            <h3 class="text-xl font-bold text-slate-800">
                {{ $title }}
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Últimos movimientos registrados
            </p>
        </div>

        <x-icons.clock class="w-6 h-6 text-slate-400"/>

    </div>

    <div class="space-y-4">

        @forelse ($actividades as $actividad)

            <div class="flex items-center gap-4">

                {{-- Punto de color --}}
                <div
                    class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                    style="background-color: {{ $actividad->tipoActividad->color ?? '#64748b' }}"
                ></div>

                {{-- Información --}}
                <div class="flex-1">

                    <p class="font-medium text-slate-700">
                        {{ $actividad->nombre }}
                    </p>

                    <p class="text-sm text-slate-500">
                        {{ $actividad->tipoActividad->nombre ?? 'Sin tipo' }}
                    </p>

                </div>

                {{-- Fecha --}}
                <span class="text-xs text-slate-400">
                    {{ $actividad->updated_at?->format('d/m/Y') ?? '—' }}
                </span>

            </div>

        @empty

            <div class="text-sm text-slate-500">
                No hay actividades registradas todavía.
            </div>

        @endforelse

    </div>

</x-ui.card>