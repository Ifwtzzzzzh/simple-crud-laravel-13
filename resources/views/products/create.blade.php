<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add Product - Praktikum 14</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="max-w-3xl mx-auto px-4 py-10">
        <div class="text-center">
            <h3 class="text-2xl font-bold mb-2">Praktikum Pertemuan 14</h3>
            <h5 class="text-sm">
                <a href="https://itpln.ac.id/" class="text-blue-600 hover:underline">itpln.ac.id</a>
            </h5>
            <hr class="my-6 border-gray-200">
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-lg font-bold text-gray-900">ADD NEW PRODUCT</h4>
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition">
                        ← Kembali
                    </a>
                </div>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">PRODUCT IMAGE</label>
                        <input type="file" name="image"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 file:cursor-pointer border border-gray-200 rounded-lg p-2 @error('image') border-red-500 @enderror">
                        @error('image')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">TITLE</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Masukkan Judul Produk"
                               class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 border-gray-200 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">DESCRIPTION</label>
                        <textarea name="description" rows="4" placeholder="Masukkan Deskripsi Produk"
                                  class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 border-gray-200 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">PRICE (Rp)</label>
                            <!-- Ganti bagian value menggunakan kondisi yang aman di bawah ini -->
                            <input type="text" name="price" id="price"
                                value="{{ old('price') }}"
                                placeholder="Contoh: 150.000"
                                class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 border-gray-200 @error('price') border-red-500 @enderror">
                            @error('price')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">STOCK</label>
                            <input type="number" name="stock" value="{{ old('stock', 0) }}" placeholder="Contoh: 10"
                                   class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 border-gray-200 @error('stock') border-red-500 @enderror">
                            @error('stock')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="reset" class="px-4 py-2 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                            RESET
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-sm font-semibold text-white transition">
                            SAVE PRODUCT
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <script>
        const priceInput = document.getElementById('price');
        priceInput.addEventListener('input', function (e) {
            let rawValue = e.target.value.replace(/\D/g, "");
            if (rawValue === "") {
                e.target.value = "";
                return;
            }
            let formattedValue = new Intl.NumberFormat('id-ID').format(rawValue);
            e.target.value = formattedValue;
        });
    </script>
</body>
</html>
