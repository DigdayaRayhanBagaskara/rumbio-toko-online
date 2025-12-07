<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        return view("pages.home");
    }
    public function product()
    {
        $products = Product::all();

        return view("pages.product", compact("products"));
    }
    public function checkout(string $id)
    {
        $product = Product::findOrFail($id);
        $admin = User::first();

        return view("pages.checkout", compact("product", "admin"));
    }
}
