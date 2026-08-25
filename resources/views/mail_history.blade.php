@extends('layout')

@section('vite')
    @vite([
        'resources/js/mail_history.js'
    ])
@endsection

@section('content')

    <div id="global-alert" class="alert d-none" role="alert"></div>

    @if(session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Email History</h2>
    </div>

    <div class="mb-4">
        <a href="{{ url('product') }}" class="btn btn-success">
            Product List
        </a>

        <a href="{{ route('mail') }}" class="btn btn-primary">
            <i class="fa-solid fa-paper-plane"></i>
            Send Mail
        </a>
    </div>

    <table id="mailTable" class="table table-bordered table-striped w-100">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Receiver</th>
                <th>Product</th>
                <th>Content</th>
            </tr>
        </thead>

        <tbody>

            @if(isset($mail) && $mail->count())

                @foreach($mail as $data)

                    <tr id="row-{{ $data->id }}">

                        <td>{{ $data->id }}</td>

                        <td>
                            {{ $data->users->pluck('email')->implode(', ') }}
                        </td>

                        <td>
                            {{ $data->products->pluck('name')->implode(', ') }}
                        </td>

                        <td>
                            {{ $data->contant ?? 'N/A' }}
                        </td>

                    </tr>

                @endforeach

            @else

                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No mail history found.
                    </td>
                </tr>

            @endif

        </tbody>

    </table>

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/bootstrap_bundel.js') }}"></script>
    <script src="{{ asset('js/datatables.js') }}"></script>
    <script src="{{ asset('js/datatable_bootstrap.js') }}"></script>
    <script src="{{ asset('js/datatable_buttons.js') }}"></script>
    <script src="{{ asset('js/buttons.js') }}"></script>
    <script src="{{ asset('js/ajax.js') }}"></script>

    <script>
        $(document).ready(function () {

            setTimeout(function () {

                $('.alert').fadeOut('slow');

            }, 3000);

        });
    </script>

@endsection