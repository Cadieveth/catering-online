<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-5">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold text-gray-800">
                Purchase Order
                </h2>

                <div>
                    @if ($orders->count() > 0)
                        <div class="overflow-x-auto mt-6">
                            <table class="min-w-full border border-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                                            PO Number
                                        </th>
                                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">
                                            Tanggal
                                        </th>
                                        <th class="px-4 py-2 text-right text-sm font-semibold text-gray-700">
                                            Total Harga
                                        </th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">
                                            Status
                                        </th>
                                        <th class="px-4 py-2 text-center text-sm font-semibold text-gray-700">
                                            Action
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($orders as $order)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2 text-sm">
                                                {{ $order->po_number }}
                                            </td>

                                            <td class="px-4 py-2 text-sm">
                                                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                                            </td>

                                            <td class="px-4 py-2 text-sm text-right">
                                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                            </td>

                                            <td class="px-4 py-2 text-sm text-center">
                                                <span class="
                                                    px-2 py-1 rounded text-xs font-semibold
                                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-700
                                                    @elseif($order->status === 'paid') bg-green-100 text-green-700
                                                    @else bg-red-100 text-red-700
                                                    @endif
                                                ">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 text-sm text-center space-x-2">

    {{-- DETAIL --}}
    <a href="{{ route('customer.purchase-orders.show', $order->id) }}"
        class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">
        <i class="fa-solid fa-magnifying-glass"></i>
    </a>

    {{-- PAY (HANYA JIKA PENDING) --}}
    @if ($order->status === 'pending')
        <form action="{{ route('customer.purchase-orders.pay', $order->id) }}"
              method="POST"
              class="inline">
            @csrf
            <button type="submit"
                class="inline-flex items-center px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700"
                onclick="return confirm('Bayar pesanan ini?')">
                <i class="fa-solid fa-money-check-dollar"></i>
            </button>
        </form>
    @endif

</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!-- JIKA BELUM ADA PESANAN -->
                        <div class="text-center py-12">
                            <!-- <p class="text-gray-500 text-lg mb-4">
                                Belum ada pesanan
                            </p>

                            <a href="{{ route('customer.orders.index') }}"
                            class="inline-block bg-orange-600 hover:bg-orange-700
                                    text-white font-bold py-2 px-4 rounded transition">
                                Buat Pesanan Sekarang
                            </a> -->
                            <p class="text-gray-500 text-lg mb-4">
                                Belum ada pesanan, <a href="{{ route('customer.orders.index') }}" class="text-orange-600 hover:text-orange-700 underline transition">Buat Pesanan Sekarang</a>.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>