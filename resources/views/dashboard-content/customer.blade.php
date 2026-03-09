<div class="bg-white p-6 rounded-lg shadow text-orange-600">
    <h3 class="text-lg font-bold">Halo, {{ Auth::user()->name }}!</h3>
    <p>Selamat Memesan! Menu katering hari ini sangat spesial untuk Anda.</p>

    <div class="flex justify-center mt-10">
        <a href="{{ route('customer.orders.index') }}"
            class="inline-block bg-orange-600 hover:bg-orange-700
            text-white font-bold py-2 px-4 rounded transition">
            Pesan Sekarang
        </a>
    </div>
</div>