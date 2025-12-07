<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(GuestController::class)->group(function () {
    Route::get("/", "index")->name("home.guest");
    Route::get("/product", "product")->name("product.guest");
    Route::get("/product/{id}", "checkout")->name("checkout.guest");
});

Route::controller(AdminController::class)->group(function () {
    Route::get("/admin", "login")->name("login");
    Route::post("/admin", "authenticate")->name("login.auth");
    Route::get("/logout", "logout")->name("logout.auth");
});

Route::middleware("auth")->group(function () {
    Route::prefix("/administrator")->group(function () {
        Route::controller(AdminController::class)->group(function () {
            Route::get("/", "index")->name("product.admin");
            Route::resource("/product", ProductController::class);
            Route::get("/profile", "profile")->name("profile.admin");
            Route::put("/profile/phone", "phoneUpdate")->name("phone.admin");
            Route::put("/profile/account", "accountUpdate")->name("account.admin");
        });
    });
});
