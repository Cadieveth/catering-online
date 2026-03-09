<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Menu Catering</h2>
                    <a href="{{ route('menus.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded transition">
                        <i class="fa-solid fa-plus fa-sm mr-2"></i> Tambah Menu
                    </a>
                </div>

                @if (session('success'))
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 2000)"
                        x-show="show"
                        x-transition
                        class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"
                    >
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-gray-200">
                            <th class="py-3 px-4">Gambar</th>
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Menu</th>
                            <th class="py-3 px-4">Harga</th>
                            <th class="py-3 px-4">Stok</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-4">
                                    @if($menu->menu_img)
                                        <img src="{{ asset('storage/' . $menu->menu_img) }}" class="w-16 h-16 object-cover rounded shadow">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No Image</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono">{{ $menu->menu_code }}</td>
                                <td class="py-3 px-4 font-bold">{{ $menu->menu_name }}</td>
                                <td class="py-3 px-4 text-orange-600 font-bold">Rp {{ number_format($menu->menu_price, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">{{ $menu->menu_qty }} porsi</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <!-- EDIT -->
                                        <a href="{{ route('menus.edit', $menu->id) }}"
                                        class="text-yellow-500 hover:text-yellow-700">
                                            <i class="fa-solid fa-pen-to-square fa-sm"></i>
                                        </a>

                                        <!-- DELETE -->
                                        <form action="{{ route('menus.destroy', $menu->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin mau hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fa-solid fa-trash fa-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-gray-500">No Data Available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>