@extends('layouts.guest')

@section('content')
    <!-- Spinner Start -->
    <x-utils.spinner />
    <!-- Spinner End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid" src=" {{ asset("storage/product/$product->picture") }} " alt="">
                </div>
                <div class="col-md-6 col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <h1 class="display-6">Pemesanan</h1>
                        <p class="text-success fs-5 mb-4">Isi form berikut untuk melanjutkan pemesanan</p>
                        <div>
                            <div class="row g-3">
                                <input type="text" class="form-control" id="phone" value="{{ $admin->phone }}"
                                    hidden>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="name">
                                        <label for="name">Nama Kamu</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="address">
                                        <label for="address">Alamat Kamu</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="productName"
                                            value="{{ $product->name }}" readonly>
                                        <label for="productName">Produk</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="productDescription" style="height: 100px" readonly>{{ $product->description }}</textarea>
                                        <label for="productDescription">Deskripsi Produk</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="productPrice"
                                            value="{{ $product->price }}" readonly>
                                        <label for="productPrice">Harga Produk</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="productCount">
                                        <label for="productCount">Jumlah Pembelian</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="productTotal" readonly>
                                        <label for="productTotal">Total Harga (Rp)</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button id="formOrder" class="btn btn-success py-2 px-4">Pesan Sekarang</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->
@endsection
