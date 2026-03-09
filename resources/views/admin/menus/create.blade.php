<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- HEADER --}}
                <div class="flex items-center gap-3 mb-6">
                    <a href="{{ route('menus.index') }}"
                       class="flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 transition">
                        <i class="fa-solid fa-angle-left fa-sm"></i>
                    </a>

                    <h2 class="text-2xl font-bold text-gray-800">
                        Form Add Catering Menu
                    </h2>
                </div>

                {{-- NOTIFIKASI ERROR --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                        <ul class="list-disc ml-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM --}}
                <form action="{{ route('menus.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="flex">
                        <div class="w-1/3 mr-2">
                            <x-input-label for="menu_code" value="Kode Menu"/>
                            <x-text-input id="menu_code" name="menu_code" class="mt-1 block w-full"/>
                        </div>

                        <div class="w-2/3 mx-2">
                            <x-input-label for="menu_name" value="Nama Menu"/>
                            <x-text-input id="menu_name" name="menu_name" class="mt-1 block w-full"/>
                        </div>

                        <div class="w-1/3 ml-2">
                            <x-input-label for="menu_qty" value="Jumlah Menu"/>
                            <x-text-input id="menu_qty" name="menu_qty" type="number" min="0"
                                          class="mt-1 block w-full"/>
                        </div>
                    </div>

                    <div class="flex mt-4">
                        <div class="w-3/5 mr-2">
                            <x-input-label for="menu_img" value="Foto Menu"/>
                            <input type="file" name="menu_img" id="menu_img"
                                   class="mt-1 block w-full"
                                   accept="image/*">
                        </div>

                        <div class="w-2/5 ml-2">
                            <x-input-label for="menu_price" value="Harga Menu"/>
                            <x-text-input name="menu_price"
                                          class="mt-1 block w-full"
                                          oninput="this.value=this.value.replace(/[^0-9]/g,'')"/>
                        </div>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="menu_desc" value="Keterangan Menu"/>
                        <textarea name="menu_desc"
                                  rows="2"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                         focus:border-orange-500 focus:ring-orange-500"></textarea>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                            <i class="fa-solid fa-check fa-sm mr-2"></i>Submit
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
