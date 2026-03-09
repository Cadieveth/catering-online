<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                
                <div class="flex items-center gap-3 mb-6">
                    <a href="{{ route('customer.purchase-orders.index') }}"
                       class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 transition">
                        <i class="fa-solid fa-angle-left fa-sm"></i>
                    </a>

                    <h2 class="text-2xl font-bold">
                        Detail Purchase Order
                    </h2>
                </div>

                <div class="mb-4">
                    <strong>PO Number:</strong> {{ $order->po_number }} <br>
                    <strong>Tanggal:</strong> {{ $order->order_date }} <br>
                    <strong>Status:</strong> {{ ucfirst($order->status) }} <br>
                    <strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </div>

                <hr class="my-4">

                <h3 class="text-lg font-semibold mb-2">Detail Menu</h3>

                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Menu</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Qty</th>
                            <th class="border p-2">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->details as $detail)
                        <tr>
                            <td class="border p-2">{{ $detail->menu_name }}</td>
                            <td class="border p-2">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="border p-2 text-center">{{ $detail->qty }}</td>
                            <td class="border p-2">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
