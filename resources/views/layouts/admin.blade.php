<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Administator</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->


    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href=" {{ asset('css/bootstrap.min.css') }} " rel="stylesheet">
    <link href="{{ asset('lib/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/simple-datatables/style.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('css/style-admin.css') }}" rel="stylesheet">
</head>

<body>
    @include('partials.admin.navbar')
    @include('partials.admin.sidebar')
    @yield('content')

    <!-- Vendor JS Files -->
    <script src="{{ asset('lib/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('lib/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('lib/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('lib/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('lib/tinymce/tinymce.min.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('js/main-admin.js') }}"></script>

</body>

</html>
