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
                                <h5 class="card-title">Produk</h5>
                                @if (session('success'))
                                    <div class="alert alert-success text-center" role="alert">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <button class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#modalAddProduct">Tambah Produk</button>

                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama Produk</th>
                                            <th scope="col">Harga</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($products as $index => $item)
                                            <tr>
                                                <th scope="row"> {{ $index + 1 }} </th>
                                                <td> {{ $item->name }} </td>
                                                <td> Rp. {{ $item->price }} </td>
                                                <td class="d-flex gap-2 flex-wrap">
                                                    <a href="{{ route('product.show', $item->product_id) }}"
                                                        class="btn btn-success"><i class="bi bi-info-circle-fill"></i></a>
                                                    <button class="btn btn-warning" data-bs-toggle="modal"
                                                        data-bs-target="#modalEditProduct{{ $item->product_id }}"><i
                                                            class="bi bi-pencil-square"></i></button>
                                                    <button class="btn btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#modalDeleteProduct{{ $item->product_id }}"><i
                                                            class="bi bi-trash"></i></button>
                                                </td>
                                            </tr>
                                        @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div><!-- End Left side columns -->
                {{-- Modal Create --}}
                <div class="modal fade" id="modalAddProduct" tabindex="-1" aria-labelledby="modalAddProductLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Tambah Produk</h5>

                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action=" {{ route('product.store') }} " method="POST" enctype="multipart/form-data"
                                    class="row gap-3">
                                    @csrf
                                    <div class="col-12">
                                        <label for="name" class="form-label">Nama</label>
                                        <input type="text" class="form-control" id="name" name="name">
                                    </div>
                                    <div class="col-12">
                                        <label for="price" class="form-label">Harga (Rp)</label>
                                        <input type="text" class="form-control" id="price" name="price">
                                    </div>
                                    <div class="col-12">
                                        <label for="description" class="form-label">Deskripsi</label>
                                        {{-- <input type="text" class="form-control" id="description" name="description"> --}}
                                        <textarea class="form-control" id="description" name="description"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="file" class="form-label">Gambar</label>
                                        <input type="file" class="form-control" id="file" name="file">
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-success">Tambah Produk</button>
                                    </div>
                                </form><!-- Vertical Form -->
                            </div>
                            {{-- <div class="modal-footer">
                                <button type="button" class="btn btn-success"> Produk</button>
                            </div> --}}
                        </div>
                    </div>
                </div>

                {{-- Modal Delete --}}
                @foreach ($products as $item)
                    <div class="modal fade" id="modalDeleteProduct{{ $item->product_id }}" tabindex="-1"
                        aria-labelledby="modalDeleteProduct{{ $item->product_id }}Label" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Hapus Produk</h5>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action=" {{ route('product.destroy', $item->product_id) }} " method="POST"
                                        class="row g-3">
                                        @csrf
                                        @method('delete')
                                        <p>Apakah anda ingin menghapus produk {{ $item->name }} ?
                                        </p>

                                        <div class="text-end">
                                            <button type="submit" class="btn btn-danger">Hapus
                                                Produk</button>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Modal Edit --}}
                @foreach ($products as $item)
                    <div class="modal fade" id="modalEditProduct{{ $item->product_id }}" tabindex="-1"
                        aria-labelledby="modalEditProductLabel{{ $item->product_id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Edit Produk</h5>

                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action=" {{ route('product.update', $item->product_id) }} " method="POST"
                                        enctype="multipart/form-data" class="row gap-3">
                                        @csrf
                                        @method('put')
                                        <div class="col-12">
                                            <label for="name" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="{{ $item->name }}">
                                        </div>
                                        <div class="col-12">
                                            <label for="price" class="form-label">Harga (Rp)</label>
                                            <input type="text" class="form-control" id="price" name="price"
                                                value="{{ $item->price }}">
                                        </div>
                                        <div class="col-12">
                                            <label for="description" class="form-label">Deskripsi</label>

                                            <textarea class="form-control" id="description" name="description"> {{ $item->description }} </textarea>
                                        </div>
                                        <div class="col-12">
                                            <label for="file" class="form-label">Gambar</label>
                                            <input type="file" class="form-control" id="file" name="file">
                                        </div>
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-success">Edit
                                                Produk</button>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

    </main><!-- End #main -->
@endsection
