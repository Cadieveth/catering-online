<x-app-layout>
<div class="py-12 max-w-7xl mx-auto">
    <div class="bg-white p-6 rounded shadow">

        <div class="flex items-center gap-3 mb-6">
                    <a href="{{ route('menus.index') }}"
                       class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 transition">
                        <i class="fa-solid fa-angle-left fa-sm"></i>
                    </a>

                    <h2 class="text-2xl font-bold text-gray-800">
                        Form Edit Catering Menu
                    </h2>
                </div>

        <form action="{{ route('menus.update', $menu->id) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex">
                <div class="w-1/3 mr-2">
                    <x-input-label value="Kode Menu" />
                    <x-text-input
                        value="{{ $menu->menu_code }}"
                        disabled
                        class="mt-1 block w-full bg-gray-100" />
                </div>

                <div class="w-2/3 mx-2">
                    <x-input-label value="Nama Menu" />
                    <x-text-input
                        name="menu_name"
                        value="{{ $menu->menu_name }}"
                        class="mt-1 block w-full" />
                </div>

                <div class="w-1/3 ml-2">
                    <x-input-label value="Jumlah" />
                    <x-text-input
                        name="menu_qty"
                        type="number"
                        value="{{ $menu->menu_qty }}"
                        class="mt-1 block w-full" />
                </div>
            </div>

            <div class="flex mt-4">
                <div class="w-3/5 mr-2">
                    <x-input-label value="Foto Menu" />
                    <input type="file" name="menu_img" class="mt-1">
                    @if ($menu->menu_img)
                        <img src="{{ asset('storage/'.$menu->menu_img) }}"
                            class="mt-2 w-32 rounded">
                    @endif
                </div>

                <div class="w-2/5 ml-2">
                    <x-input-label value="Harga" />
                    <x-text-input
                        name="menu_price"
                        value="{{ $menu->menu_price }}"
                        class="mt-1 block w-full" />
                </div>
            </div>

            <!-- DESC -->
            <div class="mb-6 mt-4">
                <x-input-label value="Keterangan" />
                <textarea name="menu_desc"
                    class="w-full rounded border-gray-300">
                    {{ $menu->menu_desc }}
                </textarea>
            </div>

            <div class="flex justify-end">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    <i class="fa-regular fa-pen-to-square fa-sm mr-2"></i>Update
                </button>
            </div>

        </form>
    </div>
</div>
</x-app-layout>
