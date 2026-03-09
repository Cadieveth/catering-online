@props([
    'name'
])

@switch($name)

    @case('chevron-left')
        <svg xmlns="http://www.w3.org/2000/svg"
             {{ $attributes->merge(['class' => 'w-5 h-5']) }}
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 19l-7-7 7-7" />
        </svg>
        @break

    @case('plus')
        <svg xmlns="http://www.w3.org/2000/svg"
             {{ $attributes->merge(['class' => 'w-5 h-5']) }}
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 4v16m8-8H4" />
        </svg>
        @break

    @case('trash')
        <svg xmlns="http://www.w3.org/2000/svg"
             {{ $attributes->merge(['class' => 'w-5 h-5']) }}
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                     a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22m-5-3H6" />
        </svg>
        @break

    @default
        {{-- optional: icon default / kosong --}}
@endswitch
