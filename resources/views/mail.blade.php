@extends('layout')

@section('custom link')
    <link rel="stylesheet" href="{{ asset('css/select_multi.css') }}">
    {{-- <style>
        /* Place this in your CSS file */
select.selectpicker.form-control {
    position: absolute !important;
    bottom: 0;
    left: 50%;
    display: block !important;
    width: 0.5px !important;
    height: 0.5px !important;
    padding: 0 !important;
    opacity: 0 !important;
    border: none !important;
}

    </style> --}}
@endsection
{{-- 
@section('vite')
    @vite([
        'resources/js/app.js',
        'resources/js/mail.js'
    ])
@endsection --}}
@section('vite')
    @if (app()->environment('local') && request()->is('mail*')) 
        {{-- Use Laravel's built-in asset locator to bypass the dev server --}}
        <script type="module" src="{{ Vite::asset('resources/js/app.js') }}"></script>
        <script type="module" src="{{ Vite::asset('resources/js/mail.js') }}"></script>
    @else
        @vite([
            'resources/js/app.js',
            'resources/js/mail.js'
        ])
    @endif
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

    <h2>Send Mail For Product Issue</h2>

    <div class="mt-4">
        <a href="{{ url('product') }}" class="btn btn-success">
            Go Back
        </a>
    </div>

    <div class="mt-4">

        <form id="mailForm" action="{{ route('send.email') }}" data-url="{{ route('send.email') }}" method="POST" novalidate>

            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">
                    Your Email <span class="text-danger">*</span>
                </label>

                <input type="email" id="email" name="_replyto" class="form-control"
                    value="{{ old('_replyto', isset($userEmail) ? $userEmail : '') }}" required>

                <small class="text-danger error-text" id="error-_replyto"></small>
            </div>

            <div class="mb-3">

                <label for="user" class="form-label fw-bold">
                    Send Mail To
                </label>

                <select name="user[]" id="user" class="selectpicker form-control" multiple data-live-search="true"
                    data-actions-box="true" title="Select Users" required onkeyup="clearErrors()">

                    @if(isset($users) && $users->count())

                        @foreach($users as $user)

                            <option value="{{ $user->id }}" {{ collect(old('user'))->contains($user->id) ? 'selected' : '' }}>
                                {{ $user->email }}
                            </option>

                        @endforeach

                    @endif

                </select>
                <small class="text-danger error-text" id="error-user"></small>
                    
            </div>

            <div class="mb-3">

                <label for="products" class="form-label fw-bold">
                    Select Products
                </label>

                <select name="products[]" id="products" class="selectpicker form-control" multiple data-live-search="true"
                    data-actions-box="true" title="Choose Products" required>

                    @if(isset($products) && $products->count())

                        @foreach($products as $product)

                            <option value="{{ $product->id }}" {{ collect(old('products'))->contains($product->id) ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>

                        @endforeach

                    @endif

                </select>

                <small class="text-danger error-text" id="error-products"></small>

            </div>


            
            <div class="mb-3">

                <label for="ckeditor" class="form-label">
                    Additional Details
                </label>

                <textarea id="ckeditor" name="contant" rows="5" class="form-control ckeditor"
                    placeholder="Any specific requirements...">{{ old('contant') }}</textarea>


            </div>

            <button type="submit" id="button" class="btn btn-primary">

                <i class="fa-solid fa-paper-plane"></i>
                Send Mail

            </button>

        </form>

    </div>

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/bootstrap_bundel.js') }}"></script>
    <script src="{{ asset('js/ajax.js') }}"></script>
    <script src="{{ asset('js/datatables.js') }}"></script>
    <script src="{{ asset('js/datatable_bootstrap.js') }}"></script>

    <script src="{{ asset('js/datatable_buttons.js') }}"></script>

    <script src="{{ asset('js/buttons.js') }}"></script>
    <script src="{{ asset('js/select_multi.js') }}"></script>
    <script src="{{ asset('js/ckedit.js') }}"></script>

@endsection