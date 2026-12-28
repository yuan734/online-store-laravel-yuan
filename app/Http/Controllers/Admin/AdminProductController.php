<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $viewData = [];
        $viewData["title"] = "Admin Page - Products - Online Store";
        $viewData["products"] = Product::all();

        return view('admin.product.index')
            ->with("viewData", $viewData);
    }

    // Menambahkan produk baru
    public function store(Request $request)
    {
        // Validasi menggunakan model Product
        Product::validate($request);

        $newProduct = new Product();

        $newProduct->setName($request->input('name'));
        $newProduct->setDescription($request->input('description'));
        $newProduct->setPrice($request->input('price'));
        $newProduct->setImage("game.png");

        $newProduct->save();

        // Mengunggah gambar produk
        if ($request->hasFile('image')) {
            $imageName = $newProduct->getId() . "." .
                $request->file('image')->extension();

            Storage::disk('public')->put(
                $imageName,
                file_get_contents(
                    $request->file('image')->getRealPath()
                )
            );

            $newProduct->setImage($imageName);
            $newProduct->save();
        }

        return back();
    }

    // Menampilkan halaman edit produk
    public function edit(int $id)
    {
        $viewData = [];
        $viewData["title"] = "Admin Page - Edit Product";
        $viewData["product"] = Product::findOrFail($id);

        return view('admin.product.edit')
            ->with("viewData", $viewData);
    }

    // Memperbarui data produk
    public function update(Request $request, int $id)
    {
        // Validasi menggunakan model Product
        Product::validate($request);

        $product = Product::findOrFail($id);

        $product->setName($request->input('name'));
        $product->setDescription($request->input('description'));
        $product->setPrice($request->input('price'));

        // Jika admin mengunggah gambar baru
        if ($request->hasFile('image')) {
            $imageName = $product->getId() . "." .
                $request->file('image')->extension();

            Storage::disk('public')->put(
                $imageName,
                file_get_contents(
                    $request->file('image')->getRealPath()
                )
            );

            $product->setImage($imageName);
        }

        $product->save();

        return redirect()->route('admin.product.index');
    }

    // Menghapus produk
    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return back();
    }
}
