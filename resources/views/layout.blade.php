<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Product CRUD')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('font-awesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ex-datatble.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sweetalert.css') }}">

    <link rel="stylesheet" href="{{ asset('css/datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buttons.css') }}">
    @yield('custom link')


    <style>
        .preview-img {
            cursor: pointer;
            transition: .2s;
        }

        .preview-img:hover {
            transform: scale(1.05);
        }

        tfoot input {
            width: 100%;
            padding: 3px;
            box-sizing: border-box;
            display: table-header-group;

        }
    </style>
    @yield('vite')


</head>

<body class="container mt-5">
    @yield('content')

</body>

</html>