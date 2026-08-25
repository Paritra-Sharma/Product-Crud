@extends('layout')

@section('content')

<div class="container mt-5">

    <div class="border border-primary rounded p-4 col-md-6 offset-md-3">

        <h4 class="mb-4 text-center">
            Login
        </h4>

        <div id="global-alert" class="alert d-none"></div>

        <form id="loginForm" action="{{ route('login') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Email</label>

                <input type="email" class="form-control" name="email" id="email" autocomplete="email">

                <small class="text-danger error-text" id="error-email">
                </small>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="password" class="form-control" name="password" id="password"
                    autocomplete="current-password">

                <small class="text-danger error-text" id="error-password">
                </small>

            </div>

            <button type="submit" id="loginBtn" class="btn btn-primary">

                Login

            </button>

            <a href="{{ url('/') }}" class="btn btn-secondary">

                Sign Up

            </a>

        </form>

    </div>

</div>
<script src="{{ asset('js/jquery.js') }}"></script>
<script src="{{ asset('js/bootstrap_bundel.js') }}"></script>

<script src="{{ asset('js/buttons.js') }}"></script>
<script src="{{ asset('js/ajax.js') }}"></script>

<script>

    $(document).ready(function () {

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN':

                    $('meta[name="csrf-token"]').attr('content')

            }

        });

        $('#loginForm').submit(function (e) {

            e.preventDefault();

            $('.error-text').text('');

            $('#global-alert')
                .removeClass('alert-danger alert-success')
                .addClass('d-none')
                .text('');

            let button = $('#loginBtn');

            button.prop('disabled', true);

            button.text('Logging in...');

            $.ajax({

                url: $(this).attr('action'),

                type: 'POST',

                data: $(this).serialize(),

                dataType: 'json',

                success: function (response) {

                    $('#global-alert')

                        .removeClass('d-none')

                        .addClass('alert-success')

                        .text(response.message);

                    if (response.redirect) {

                        setTimeout(function () {

                            window.location.href = response.redirect;

                        }, 600);

                    }

                },

                error: function (xhr) {

                    button.prop('disabled', false);

                    button.text('Login');

                    if (xhr.status === 422) {

                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function (key, value) {

                            $('#error-' + key).text(value[0]);

                        });

                    }

                    else {

                        $('#global-alert')

                            .removeClass('d-none')

                            .addClass('alert-danger')

                            .text('Something went wrong. Please try again.');

                    }

                }

            });

        });

    });

</script>