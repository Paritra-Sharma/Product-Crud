@extends('layout')

@section('vite')

@vite([
    'resources/js/product.js'
])

@section('content')

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        </script>
    @endif

    @if(isset($errors) || session('success'))
        <div id="global-alert" class="alert d-none"></div>
    @endif

    <div class="d-flex justify-content-between mb-4">

        <h2>Product Dashboard</h2>

        <div>

            <a href="{{ route('products.pdf') }}" id="btn-export-pdf" class="btn btn-secondary">
                <i class="fa-solid fa-file-pdf"></i>
            </a>

            <a href="{{ route('products.export') }}" id="btn-export-excel" class="btn btn-success">
                <i class="fa-solid fa-file-csv"></i>
            </a>

            @auth
                @if(isset(auth()->user()->is_admin) && auth()->user()->is_admin)
                    <a href="/addProduct" class="btn btn-info">
                        <i class="fa-solid fa-cart-plus"></i>
                    </a>
                @endif
            @endauth

            <a href="{{ route('logout') }}" id="logoutBtn" class="btn btn-danger">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>

        </div>

    </div>

    <div class="mt-5">

        <a href="{{ route('mail') }}" id="mailIssue" class="btn btn-success">
            Send Mail
        </a>

        <a href="{{ route('mail_history') }}" id="mailHistory" class="btn btn-success">
            Mail History
        </a>

    </div>

    <div class="mt-2">

        <form method="GET" action="{{ url('product') }}">

            <div class="row mb-3">

                <div class="col-md-3">

                    <input type="text" name="search_id" id="search_id"
                        value="{{ isset(request()->search_id) ? request()->search_id : '' }}" class="form-control"
                        placeholder="Search by Id...">

                </div>

                <div class="col-md-3">

                    <input type="text" name="search_name" id="search_name"
                        value="{{ isset(request()->search_name) ? request()->search_name : '' }}" class="form-control"
                        placeholder="Search by Name...">

                </div>

                <div class="col-md-3">

                    <input type="text" name="search_detail" id="search_detail"
                        value="{{ isset(request()->search_detail) ? request()->search_detail : '' }}" class="form-control"
                        placeholder="Search by Details...">

                </div>

                <div class="col-md-3">

                    <button type="submit" id="filter" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ url('product') }}" class="btn btn-secondary">
                        Clear
                    </a>

                </div>

            </div>

        </form>

    </div>
    <table id="productTable" class="table table-bordered table-striped w-100">

        <thead id="header" class="table-dark">

            <tr>

                <th>ID</th>

                <th>Name</th>

                <th>Details</th>

                <th>Images</th>

                <th>Action</th>

            </tr>

        </thead>

        <tbody>

        </tbody>

    </table>

    <div class="mt-2 form-group">

        <form action="{{ route('product.import') }}" method="POST" id="importForm" enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <input type="file" name="import_file" class="form-file-input form-control" required>

                @if(isset($errors) && $errors->has('import_file'))

                    <small class="text-danger">

                        {{ $errors->first('import_file') }}

                    </small>

                @endif

            </div>

            <button class="btn btn-primary">

                <i class="fa-solid fa-file-import"></i>

                Import file

            </button>

        </form>

    </div>

    <script src="{{ asset('js/jquery.js') }}"></script>

    <script src="{{ asset('js/bootstrap_bundel.js') }}"></script>

    <script src="{{ asset('js/datatables.js') }}"></script>

    <script src="{{ asset('js/datatable_bootstrap.js') }}"></script>

    <script src="{{ asset('js/datatable_buttons.js') }}"></script>

    <script src="{{ asset('js/buttons.js') }}"></script>

    <script src="{{ asset('js/ajax.js') }}"></script>

    <script src="{{ asset('js/sweetalert.js') }}"></script>


@endsection