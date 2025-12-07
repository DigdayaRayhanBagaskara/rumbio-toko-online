<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::orderBy("created_at", "desc")->get();

        return view("pages.admin.home", compact("products"));
    }
    public function profile()
    {

        return view("pages.admin.profile");
    }
    public function login()
    {
        return view("pages.login");
    }
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();
            return redirect()->route("product.admin");
        }

        return back()->with("error", "Login Gagal. Pastikan Email dan Password sudah benar");
    }
    public function logout(Request $request)
    {
        // dd(Auth::user()->password);
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function phoneUpdate(Request $request)
    {
        $validation = $request->validate([
            "phone" => "required",

        ]);

        $userModel = User::findOrFail(Auth::user()->user_id);

        $userModel->phone = $validation['phone'];

        $userModel->save();
        return back()->with('success', 'Nomor WhatsApp berhasil diubah!');
    }
    public function accountUpdate(Request $request)
    {
        $validation = $request->validate([
            "email" => "email|required",
            "password" => "required"

        ]);
        $userModel = User::findOrFail(Auth::user()->user_id);

        $userModel->email = $validation['email'];
        $userModel->password = Hash::make($validation['password']);

        $userModel->save();
        return back()->with('success', 'Akun berhasil diubah!');
    }
}
