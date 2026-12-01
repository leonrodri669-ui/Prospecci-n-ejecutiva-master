@props([
    'title',
    'value' => '--',
    'color' => 'blue'
])

@php
$colors = [
    'blue' => 'bg-blue-100 text-blue-700',
    'green' => 'bg-green-100 text-green-700',
    'yellow' => 'bg-yellow-100 text-yellow-700',
    'orange' => 'bg-orange-100 text-orange-700',
    'red' => 'bg-red-100 text-red-700',
    'purple' => 'bg-purple-100 text-purple-700',
];
@endphp

<x-ui.card>

    <div class="flex items-center justify-between">

        <div>

            <p class="text-sm font-medium text-slate-500">
                {{ $title }}
            </p>

            <h2 class="mt-3 text-4xl font-bold text-slate-800">
                {{ $value }}
            </h2>

        </div>

        <div class="rounded-xl p-4 {{ $colors[$color] }}">

            {{ $icon }}

        </div>

    </div>

</x-ui.card>