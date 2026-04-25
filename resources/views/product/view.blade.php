<x-app-layout> {{-- Layout utama Laravel --}}

    <div class="py-10"> {{-- jarak atas bawah --}}
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- ================= CARD ================= --}}
            <div class="bg-white text-black shadow-xl rounded-2xl p-8">
            {{-- bg-white = lebih jelas --}}
            {{-- text-black = kontras tinggi --}}

                {{-- ================= HEADER ================= --}}
                <div class="flex items-center justify-between mb-8">

                    <div class="flex items-center gap-4">

                        {{-- BACK --}}
                        <a href="{{ route('product.index') }}"
                           class="text-gray-500 hover:text-black text-xl">
                            ←
                        </a>
                        {{-- kembali ke halaman list product --}}

                        <div>
                            <h2 class="text-xl font-semibold">
                                Product Detail
                            </h2>

                            <p class="text-sm text-gray-600">
                                Viewing product #{{ $product->id }}
                            </p>
                            {{-- menampilkan id product --}}
                        </div>
                    </div>

                    {{-- ================= ACTION ================= --}}
                    <div class="flex items-center gap-2">

                        {{-- HANYA ADMIN YANG BISA EDIT & DELETE --}}
                        @if(auth()->user()->role === 'admin')

                            {{-- EDIT --}}
                            <a href="{{ route('product.edit', $product->id) }}"
                               class="text-blue-600 hover:text-blue-800">
                                ✏️
                            </a>
                            {{-- tombol edit hanya muncul untuk admin --}}

                            {{-- DELETE --}}
                            <form action="{{ route('product.destroy', $product->id) }}" method="POST">
                                @csrf {{-- keamanan --}}
                                @method('DELETE') {{-- method delete --}}

                                <button class="text-red-600 hover:text-red-800">
                                    🗑️
                                </button>
                            </form>
                            {{-- tombol delete hanya untuk admin --}}

                        @endif

                    </div>

                </div>

                {{-- ================= DETAIL BOX ================= --}}
                <div class="bg-gray-50 border border-gray-300 rounded-xl">

                    {{-- ================= ROW NAME ================= --}}
                    <div class="grid grid-cols-[160px_1fr] px-6 py-4 border-b border-gray-300">
                        <span class="text-gray-500">Product Name</span>
                        <span class="font-semibold text-black">
                            {{ $product->name }}
                        </span>
                    </div>

                    {{-- ================= CATEGORY ================= --}}
                    <div class="grid grid-cols-[160px_1fr] px-6 py-4 border-b border-gray-300">
                        <span class="text-gray-500">Category</span>
                        <span>
                            {{ $product->kategori->name ?? '-' }}
                        </span>
                        {{-- relasi kategori --}}
                    </div>

                    {{-- ================= QTY ================= --}}
                    <div class="grid grid-cols-[160px_1fr] px-6 py-4 border-b border-gray-300">
                        <span class="text-gray-500">Quantity</span>

                        <span>
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $product->qty < 10 
                                    ? 'bg-red-500 text-white' 
                                    : 'bg-green-500 text-white' }}">
                                {{ $product->qty }} In Stock
                            </span>
                        </span>
                        {{-- warna merah = stok sedikit --}}
                    </div>

                    {{-- ================= PRICE ================= --}}
                    <div class="grid grid-cols-[160px_1fr] px-6 py-4 border-b border-gray-300">
                        <span class="text-gray-500">Price</span>
                        <span class="font-semibold text-black">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        {{-- format rupiah --}}
                    </div>

                    {{-- ================= OWNER ================= --}}
                    <div class="grid grid-cols-[160px_1fr] px-6 py-4 border-b border-gray-300 items-center">
                        <span class="text-gray-500">Owner</span>

                        <div class="flex items-center gap-2">

                            {{-- AVATAR --}}
                            <div class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-600 text-white text-sm font-bold">
                                {{ strtoupper(substr($product->user->name ?? 'U', 0, 1)) }}
                            </div>

                            {{-- NAMA USER --}}
                            <span>
                                {{ $product->user->name ?? '-' }}
                            </span>

                        </div>
                    </div>

                    {{-- ================= CREATED ================= --}}
                    <div class="grid grid-cols-[160px_1fr] px-6 py-4 border-b border-gray-300">
                        <span class="text-gray-500">Created At</span>
                        <span>
                            {{ $product->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>

                    {{-- ================= UPDATED ================= --}}
                    <div class="grid grid-cols-[160px_1fr] px-6 py-4">
                        <span class="text-gray-500">Updated At</span>
                        <span>
                            {{ $product->updated_at->format('d M Y, H:i') }}
                        </span>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>