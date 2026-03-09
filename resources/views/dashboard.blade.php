<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            
            {{-- Logika Pembagi Role --}}
            @if(Auth::user()->role == 'admin')
                @include('dashboard-content.admin')
            @else
                @include('dashboard-content.customer')
            @endif

        </div>
    </div>
</x-app-layout>
