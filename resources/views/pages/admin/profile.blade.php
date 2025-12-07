@extends('layouts.admin')

@section('content')
    <main id="main" class="main">

        <section class="section dashboard">
            <div class="row">

                <!-- Left side columns -->
                <div class="col-lg-12">
                    <div class="row">
                        <div class="card">
                            <div class="card-body pt-3">
                                <!-- Bordered Tabs -->
                                <ul class="nav nav-tabs nav-tabs-bordered">

                                    <li class="nav-item">
                                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#wa-edit">Edit
                                            WhatsApp</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab"
                                            data-bs-target="#profile-change-password">Edit Akun</button>
                                    </li>

                                </ul>
                                <div class="tab-content pt-2">

                                    <div class="tab-pane fade show active wa-edit pt-3" id="wa-edit">
                                        @if (session('success'))
                                            <div class="alert alert-success text-center" role="alert">
                                                {{ session('success') }}
                                            </div>
                                        @endif
                                        <!-- Profile Edit Form -->
                                        <form action=" {{ route('phone.admin') }} " method="POST">
                                            @csrf
                                            @method('put')
                                            <div class="row mb-3">
                                                <label for="phone" class="col-md-4 col-lg-3 col-form-label">Nomor
                                                    WhatsApp</label>
                                                <div class="col-md-8 col-lg-9">
                                                    <input type="text" class="form-control" id="phone" name="phone"
                                                        value="{{ Auth::user()->phone }}">
                                                </div>
                                            </div>


                                            <div class="text-center">
                                                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                            </div>
                                        </form><!-- End Profile Edit Form -->

                                    </div>


                                    <div class="tab-pane fade pt-3" id="profile-change-password">
                                        <!-- Change Password Form -->
                                        <form action=" {{ route('account.admin') }} " method="POST">
                                            @csrf
                                            @method('put')

                                            <div class="row mb-3">
                                                <label for="email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                                                <div class="col-md-8 col-lg-9">
                                                    <input name="email" type="email" class="form-control" id="email"
                                                        value=" {{ Auth::user()->email }} " required>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label for="password"
                                                    class="col-md-4 col-lg-3 col-form-label">Password</label>
                                                <div class="col-md-8 col-lg-9">
                                                    <input name="password" type="password" class="form-control"
                                                        id="password" required>
                                                </div>
                                            </div>

                                            <div class="text-center">
                                                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                            </div>
                                        </form><!-- End Change Password Form -->

                                    </div>

                                </div><!-- End Bordered Tabs -->

                            </div>
                        </div>
                    </div>
                </div><!-- End Left side columns -->

            </div>
        </section>

    </main><!-- End #main -->
@endsection
