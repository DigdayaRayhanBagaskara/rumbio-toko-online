<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            "name" => "required",
            "price" => "required",
            "description" => "required",
            "file" => "required|image"
        ]);

        $productModel = new Product();

        $productModel->name = $validation['name'];
        $productModel->price = $validation['price'];
        $productModel->description = $validation['description'];
        $picName = uniqid() . "." . $request->file("file")->extension();
        $request->file("file")->storeAs("public/product", $picName);
        $productModel->picture = $picName;

        // $excerpt = Str::limit(htmlspecialchars(strip_tags($request->body)), 200);

        $productModel->save();
        return redirect()->route("product.admin")->with('success', 'Produk berhasil ditambah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view("pages.admin.detail-product", compact("product"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validation = $request->validate([
            "name" => "required",
            "price" => "required",
            "description" => "required",
            "file" => "image"
        ]);

        $productModel = Product::findOrFail($id);

        $productModel->name = $validation['name'];
        $productModel->price = $validation['price'];
        $productModel->description = $validation['description'];


        if ($request->hasFile("file")) {
            Storage::delete("public/product/" . $productModel->picture);
            $picName = uniqid() . "." . $request->file("file")->extension();
            $request->file("file")->storeAs("public/product", $picName);
            $productModel->picture = $picName;
        }

        $productModel->save();
        return redirect()->route("product.admin")->with('success', 'Produk berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $articleModel = Product::findOrFail($id);

        Storage::delete("public/product/" . $articleModel->picture);
        $articleModel->delete();

        return redirect()->route("product.admin")->with('success', 'Produk berhasil dihapus!');
    }
}
