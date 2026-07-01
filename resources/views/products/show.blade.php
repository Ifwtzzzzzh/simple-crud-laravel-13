<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Product - Praktikum 14</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-4xl mx-auto px-4 py-10">
        <div class="text-center">
            <h3 class="text-2xl font-bold mb-2">Praktikum Pertemuan 14</h3>
            <h5 class="text-sm">
                <a href="https://itpln.ac.id/" class="text-blue-600 hover:underline">itpln.ac.id</a>
            </h5>
            <hr class="my-6 border-gray-200">
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h4 class="text-lg font-bold text-gray-900">DETAIL PRODUCT</h4>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition">
                    ← Kembali ke Daftar
                </a>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Bagian Gambar -->
                <div class="flex justify-center items-center bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}"
                         class="w-full max-h-[350px] object-contain rounded-lg shadow-sm"
                         alt="{{ $product->title }}">
                </div>

                <!-- Bagian Detail Teks -->
                <div class="flex flex-col justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-3">{{ $product->title }}</h1>
                        <p class="text-3xl font-extrabold text-emerald-600 mb-6">
                            {{ "Rp " . number_format($product->price,2,',','.') }}
                        </p>

                        <div class="mb-6">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $product->stock > 0 ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                Stok: {{ $product->stock }} Pcs
                            </span>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <h5 class="text-sm font-bold text-gray-700 mb-2">Deskripsi Produk:</h5>
                            <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                                {{ $product->description }}
                            </p>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100 mt-6 flex gap-3">
                        <a href="{{ route('products.edit', $product->id) }}"
                           class="w-full text-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-sm font-semibold text-white transition">
                            EDIT PRODUK
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
