@extends('layouts.admin')

@section('content')
    <main id="main" class="main">

        <section class="section dashboard">
            <div class="row">

                <!-- Left side columns -->
                <div class="col-lg-12">
                    <div class="row">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"> Detail Produk {{ $product->name }} </h5>
                                <div class="row g-5 align-items-center">
                                    <div class="col-md-6 col-lg-4 ">
                                        <img class="img-fluid" src=" {{ asset("storage/product/$product->picture ") }} "
                                            alt="">
                                    </div>
                                    <div class="col-md-6 col-lg-6 " data-wow-delay="0.5s">
                                        <div class="h-100">
                                            <p style="text-align: justify"> {{ $product->description }} </p>
                                            <p class="fw-bolder">Rp. {{ $product->price }} </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Left side columns -->

            </div>
        </section>

    </main><!-- End #main -->
@endsection
