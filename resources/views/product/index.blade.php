<x-app-layout> {{-- Layout utama Laravel (navbar, sidebar, dll) --}}

    <div class="py-10"> {{-- jarak atas bawah --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> {{-- container utama responsive --}}

            {{-- ================= CARD ================= --}}
            <div class="bg-white text-black rounded-2xl shadow-xl p-6">
            {{-- bg putih, bayangan, sudut membulat --}}

                {{-- ================= HEADER ================= --}}
                <div class="flex items-center justify-between mb-6">

                    {{-- JUDUL --}}
                    <div>
                        <h2 class="text-xl font-semibold">
                            Product List
                        </h2>

                        <p class="text-sm text-gray-600">
                            Manage your product inventory
                        </p>
                    </div>

                    {{-- BUTTON TAMBAH --}}
                    @if(auth()->user()->role === 'admin')
                    {{-- hanya admin yang bisa tambah --}}
                    <a href="{{ route('product.create') }}"
                       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow">
                        + Add Product
                    </a>
                    @endif

                </div>

                {{-- ================= TABLE ================= --}}
                <div class="overflow-x-auto rounded-xl border border-gray-300">

                    <table class="w-full text-sm text-left">

                        {{-- ================= HEADER TABLE ================= --}}
                        <thead class="bg-gray-100 border-b border-gray-400">
                            <tr>
                                <th class="px-4 py-3 border-r">No</th>
                                <th class="px-4 py-3 border-r">Product</th>
                                <th class="px-4 py-3 border-r">Category</th>
                                <th class="px-4 py-3 border-r">Stock</th>
                                <th class="px-4 py-3 border-r">Price</th>
                                <th class="px-4 py-3 border-r">Owner</th>
                                <th class="px-4 py-3 text-center">Action</th>
                            </tr>
                        </thead>

                        {{-- ================= BODY ================= --}}
                        <tbody>

                            {{-- LOOP DATA --}}
                            @forelse($products as $product)

                            <tr class="border-b hover:bg-gray-50">

                                {{-- NOMOR --}}
                                <td class="px-4 py-3 border-r">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- NAMA --}}
                                <td class="px-4 py-3 font-semibold border-r">
                                    {{ $product->name }}
                                </td>

                                {{-- KATEGORI --}}
                                <td class="px-4 py-3 border-r">
                                    {{ optional($product->kategori)->name ?? '-' }}
                                    {{-- optional = biar tidak error kalau null --}}
                                </td>

                                {{-- STOCK --}}
                                <td class="px-4 py-3 border-r">
                                    <span class="px-2 py-1 text-xs rounded-full
                                        {{ $product->qty < 10 
                                            ? 'bg-red-500 text-white'
                                            : 'bg-green-500 text-white'
                                        }}">
                                        {{ $product->qty }}
                                    </span>
                                </td>

                                {{-- PRICE --}}
                                <td class="px-4 py-3 border-r">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                {{-- OWNER --}}
                                <td class="px-4 py-3 border-r">
                                    {{ optional($product->user)->name ?? '-' }}
                                </td>

                                {{-- ACTION --}}
                                <td class="px-4 py-3">
                                    <div class="flex justify-center gap-3">

                                        {{-- VIEW (semua bisa) --}}
                                        <a href="{{ route('product.show', $product->id) }}"
                                           class="text-gray-700 hover:text-black">
                                            👁️
                                        </a>

                                        {{-- EDIT (admin ATAU pemilik) --}}
                                        @can('update', $product)
                                        <a href="{{ route('product.edit', $product->id) }}"
                                           class="text-blue-600 hover:text-blue-800">
                                            ✏️
                                        </a>
                                        @endcan

                                        {{-- DELETE (admin ATAU pemilik) --}}
                                        @can('delete', $product)
                                        <form action="{{ route('product.destroy', $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button 
                                                type="submit"
                                                onclick="return confirm('Yakin ingin menghapus produk ini? Data tidak bisa dikembalikan!')"
                                                class="text-red-600 hover:text-red-800"
                                            >
                                                🗑️
                                            </button>

                                            {{-- 
                                                Penjelasan:
                                                confirm() akan munculkan popup
                                                OK = lanjut hapus
                                                Cancel = batal
                                            --}}
                                        </form>
                                        @endcan

                                    </div>
                                </td>

                            </tr>

                            {{-- JIKA KOSONG --}}
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500">
                                    No products found.
                                </td>
                            </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>