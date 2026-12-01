<button
    {{ $attributes->merge([
        'class' => '
            bg-blue-700
            hover:bg-blue-800
            text-white
            px-5
            py-3
            rounded-xl
            font-semibold
            transition
            duration-300
            shadow-md
        '
    ]) }}>

    {{ $slot }}

</button>