<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0 px-4 px-lg-5">
    <a href=" {{ route('home.guest') }} " class="navbar-brand d-flex align-items-center">
        <h5 class="m-0 text-success "><img class="img-fluid me-2" src=" {{ asset('img/logo.png') }} " alt=""
                style="width: 45px;"><span class=" d-none d-md-inline">BUMDESMA RUMBIO NUSA MANDIRI</span></h5>
    </a>
    <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-4 py-lg-0">
            <a href="{{ route('home.guest') }}"
                class="nav-item nav-link  {{ Request::is('/') ? 'active' : '' }}">Home</a>
            <a href="{{ route('product.guest') }}"
                class="nav-item nav-link  {{ Request::is('product') ? 'active' : '' }}">Produk</a>
        </div>

    </div>
</nav>
<!-- Navbar End -->
