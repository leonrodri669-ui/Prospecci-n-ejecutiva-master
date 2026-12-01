@props([
    'title',
    'value' => 0,
    'color' => 'blue'
])

@php

$colors = [

    'blue'   => 'bg-blue-50 border-blue-500',

    'green'  => 'bg-green-50 border-green-500',

    'yellow' => 'bg-yellow-50 border-yellow-500',

    'orange' => 'bg-orange-50 border-orange-500',

    'red'    => 'bg-red-50 border-red-500',

    'gray'   => 'bg-slate-50 border-slate-400'

];

$hexColors = [

    '#22c55e' => 'green',

    '#eab308' => 'yellow',

    '#f97316' => 'orange',

    '#ef4444' => 'red',

];

$color = $hexColors[strtolower($color)] ?? $color;

$colorClass = $colors[$color] ?? $colors['blue'];

@endphp

<div class="border-l-4 rounded-lg p-4 {{ $colorClass }}">

    <div class="flex justify-between items-center">

        <span class="font-medium text-slate-700">

            {{ $title }}

        </span>

        <span class="text-2xl font-bold">

            {{ $value }}

        </span>

    </div>

</div>