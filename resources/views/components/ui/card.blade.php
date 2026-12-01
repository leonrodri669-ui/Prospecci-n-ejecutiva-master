<div {{ $attributes->merge([
    'class' => '
        bg-white
        rounded-2xl
        shadow-md
        border
        border-slate-200
        p-6
        transition
        duration-300
        hover:shadow-lg
    '
]) }}>

    {{ $slot }}

</div>