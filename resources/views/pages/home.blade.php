@extends('layouts.guest')

@section('content')
    <!-- Spinner Start -->
    <x-utils.spinner />
    <!-- Spinner End -->

    <!-- Header Start -->
    <div class="container-fluid hero-header bg-light py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 mb-3 animated slideInDown">Pakan Berkualitas untuk Pertumbuhan Optimal dan
                        Keberlanjutan.</h1>
                    <p class="animated slideInDown"> Dengan formulasi yang dirancang secara khusus, produk kami tidak hanya
                        menjamin nutrisi yang optimal tetapi juga menjaga kelestarian lingkungan melalui bahan-bahan yang
                        ramah lingkungan dan berkelanjutan</p>
                    <a href=" {{ route('product.guest') }} " class="btn btn-success py-3 px-4 animated slideInDown">Beli
                        Produk</a>
                </div>
                <div class="col-lg-6 animated fadeIn">
                    <img class="img-fluid" src="img/10638.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->
@endsection
