<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-5">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between">
                    <h2 class="text-2xl font-bold text-gray-800">
                    Pesan Katering
                    </h2>
                    <a href="{{ route('cart.index') }}" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded transition">
                        <i class="fa-solid fa-cart-arrow-down"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                

                <!-- GRID 5 KOLOM -->
                <div class="grid grid-cols-5 gap-x-2 gap-y-4">

                    @foreach ($menus as $menu)
                        <div>
                            <!-- CARD MENU -->
                            <div class="border border-gray-300 rounded-lg p-2 bg-white">
                                <div class="text-center text-xs text-gray-500">
                                    {{ $menu->menu_code }}
                                </div>

                                <div class="flex justify-center my-2">
                                    @if ($menu->menu_img)
                                        <img
                                            src="{{ asset('storage/'.$menu->menu_img) }}"
                                            class="h-24 object-contain"
                                        >
                                    @else
                                        <div class="h-24 flex items-center text-gray-400">
                                            No Image
                                        </div>
                                    @endif
                                </div>

                                <div class="font-bold text-sm">
                                    {{ $menu->menu_name }}
                                </div>

                                <div class="text-xs text-gray-600 h-10">
                                    {{ $menu->menu_desc }}
                                </div>

                                <div class="text-xs text-right mt-2">
                                    Stok: {{ $menu->menu_qty }}
                                </div>
                            </div>

                            <!-- BUTTON HARGA -->
                            <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full border border-orange-500 mt-2 rounded-lg
                                        text-center py-2 text-orange-600 font-bold
                                        hover:bg-orange-500 hover:text-white transition
                                        disabled:opacity-50 disabled:cursor-not-allowed"
                                    @if($menu->menu_qty == 0) disabled @endif
                                >
                                    Rp {{ number_format($menu->menu_price, 0, ',', '.') }}
                                </button>
                            </form>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
