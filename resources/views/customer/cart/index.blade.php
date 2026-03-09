<x-app-layout>
<div class="p-6">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('customer.orders.index') }}"
            class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 transition">
                <i class="fa-solid fa-angle-left fa-sm"></i>
            </a>

            <h2 class="text-2xl font-bold text-gray-800">
                Keranjang
            </h2>
        </div>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-2 mb-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Kode</th>
                    <th>Menu</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @php $grandTotal = 0; @endphp

                @forelse($cart as $item)
                    @php
                        $total = $item['price'] * $item['qty'];
                        $grandTotal += $total;
                    @endphp

                    <tr class="border-t text-center h-10">
                        <td class="w-[15%]">{{ $item['menu_code'] }}</td>
                        <td class="w-[15%]">{{ $item['menu_name'] }}</td>

                        <!-- QTY -->
                        <td class="w-[20%]">
                            <div class="flex justify-center">
                                <div>
                                    <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST" class="flex justify-center items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                        <button class="px-2 bg-gray-300 rounded">-</button>
                                    </form>
                                </div>
                                <div>
                                    <span class="mx-2">{{ $item['qty'] }}</span>
                                </div>
                                <div>
                                    <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                        <button
                                            class="px-2 bg-gray-300 rounded"
                                            @if($item['qty'] >= $item['stock']) disabled @endif
                                        >+</button>
                                    </form>
                                </div>
                            </div>
                        </td>

                        <td class="w-[20%]">Rp {{ number_format($item['price']) }}</td>
                        <td class="w-[20%]">Rp {{ number_format($total) }}</td>

                        <td class="w-[10%]">
                            <form action="{{ route('cart.remove', $item['menu_id']) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-600"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            Cart Empty
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- GRAND TOTAL -->
        <div class="flex justify-end mt-4">
            <div class="text-lg font-bold">
                Grand Total: Rp {{ number_format($grandTotal) }}
            </div>
        </div>

        <!-- CHECKOUT -->
        <div class="flex justify-end mt-4">
            <form action="{{ route('customer.checkout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="bg-orange-600 hover:bg-orange-700
                        text-white font-bold py-3 px-6 rounded-lg transition">
                    Checkout
                </button>
            </form>
        </div>
    </div>
</div>
</x-app-layout>
