@extends('layouts.guest')

@section('content')
    <!-- Spinner Start -->
    <x-utils.spinner />
    <!-- Spinner End -->


    <!-- Service Start -->
    <div class="container-xxl py-5" style="min-height: 100vh;">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h1 class="display-6">Produk Kami</h1>
                <p class="text-success fs-5 mb-5">Produk yang kami tawarkan</p>
            </div>
            <div class="row gap-4 justify-content-evenly">

                @foreach ($products as $item)
                    <div class="card " style="width: 18rem;">
                        <img src=" {{ asset("storage/product/$item->picture") }} " class="card-img-top py-2"
                            alt="{{ $item->name }}">
                        <div class="card-body">
                            <h5 class="card-title"> {{ $item->name }} (Rp. {{ $item->price }}) </h5>
                            <p class="card-text" style="text-align: justify">
                                {{ Str::limit(strip_tags($item->description), 40) }}
                            </p>
                            <button class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#modalProduct{{ $item->product_id }}">Detail
                                Produk</button>
                        </div>
                    </div>
                @endforeach

            </div>
            {{-- Modal --}}
            @foreach ($products as $item)
                <div class="modal fade" id="modalProduct{{ $item->product_id }}" tabindex="-1"
                    aria-labelledby="modalProductLabel{{ $item->product_id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"> {{ $item->name }} </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <p style="text-align: justify"> {{ $item->description }} </p>
                            </div>
                            <div class="modal-footer">
                                <a href="{{ route('checkout.guest', ['id' => $item->product_id]) }}" type="button"
                                    class="btn btn-success">Beli Produk</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Service End -->
@endsection
