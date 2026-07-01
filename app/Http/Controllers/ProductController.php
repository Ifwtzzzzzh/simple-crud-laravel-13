<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller {

    public function index(): View {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function show(string $id): View {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }


    public function create(): View {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->has('price')) {
            $request->merge(['price' => str_replace('.', '', $request->price)]);
        }
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'title'       => 'required|min:5',
            'description' => 'required|min:10',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
        ]);

        $image = $request->file('image');
        $image->storeAs('products', $image->hashName(), 'public');
        Product::create([
            'image'       => 'products/' . $image->hashName(),
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);
        return redirect()->route('products.index')
            ->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit(string $id): View
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if ($request->has('price')) {
            $request->merge(['price' => str_replace('.', '', $request->price)]);
        }

        $request->validate([
            'image'       => 'image|mimes:jpeg,jpg,png|max:2048',
            'title'       => 'required|min:5',
            'description' => 'required|min:10',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->storeAs('products', $image->hashName(), 'public');
            Storage::delete('public/' . $product->image);
            $product->update([
                'image'       => 'products/' . $image->hashName(),
                'title'       => $request->title,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);

        } else {
            $product->update([
                'title'       => $request->title,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);
        }
        return redirect()->route('products.index')
            ->with(['success' => 'Data Berhasil Diubah!']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        Storage::delete('public/' . $product->image);
        $product->delete();
        return redirect()->route('products.index')
            ->with(['success' => 'Data Berhasil Dihapus!']);
    }
}