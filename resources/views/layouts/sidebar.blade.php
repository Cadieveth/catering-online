<aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col">
    <div class="p-6">
        <a href="{{ route('dashboard') }}">
            <span class="text-2xl font-bold text-orange-600">Catering</span>
        </a>
    </div>
    
    <nav class="flex-1 px-4 space-y-2 overflow-y-auto">

        @if(Auth::user()->role == 'admin')
            <x-nav-link :href="route('menus.index')" :active="request()->routeIs('menus.*')" class="w-full justify-start py-3 ml-2">
                <i class="fa-solid fa-utensils mr-3 mt-0.5"></i> 
                {{ __('Menu') }}
            </x-nav-link>
        @endif

        @if(Auth::user()->role == 'customer')
            <x-nav-link :href="route('customer.orders.index')"
                :active="request()->routeIs('customer.orders.*')"
                class="w-full justify-start py-3">
                <div class="flex w-[100%]">
                    <div class="mr-3 w-[15%]"><i class="fa-solid fa-bars"></i></div>
                    <div class="w-[85%]">Menu Catering</div>
                </div>
            </x-nav-link>
            <x-nav-link :href="route('customer.purchase-orders.index')"
                :active="request()->routeIs('customer.purchase-orders.*')"
                class="w-full justify-start py-3">
                <div class="flex w-[100%]">
                    <div class="mr-3 w-[15%]"><i class="fa-solid fa-basket-shopping"></i></div>
                    <div class="w-[85%]">Pesanan Saya</div>
                </div>
            </x-nav-link>
            <x-nav-link href="#" class="w-full justify-start py-3">
                Riwayat Pesanan
            </x-nav-link>
        @endif
    </nav>
</aside>