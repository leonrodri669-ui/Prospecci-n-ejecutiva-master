@props([
    'color' => 'blue'
])

@php

$colors = [

'green'=>'bg-green-100 text-green-700',

'red'=>'bg-red-100 text-red-700',

'yellow'=>'bg-yellow-100 text-yellow-700',

'orange'=>'bg-orange-100 text-orange-700',

'blue'=>'bg-blue-100 text-blue-700',

'gray'=>'bg-slate-100 text-slate-700'

];

@endphp

<span
class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$color] }}">

{{ $slot }}

</span>