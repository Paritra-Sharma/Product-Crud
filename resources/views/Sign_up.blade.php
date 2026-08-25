@extends('layout')

@section('content')

<div class="container mt-5">

    <div class="border border-primary rounded p-4 col-md-6 offset-md-3">

        <h4 class="mb-4 text-center">
            Create Account
        </h4>

        <div id="global-alert" class="alert d-none"></div>

        <form id="signupForm" action="{{ route('Sign_up') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Name</label>

                <input type="text" class="form-control" id="name" name="name" autocomplete="name">

                <small class="text-danger error-text" id="error-name">
                </small>

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input type="email" class="form-control" id="email" name="email" autocomplete="email">

                <small class="text-danger error-text" id="error-email">
                </small>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">

                <small class="text-danger error-text" id="error-password">
                </small>

            </div>

            <button type="submit" id="signupBtn" class="btn btn-primary">

                Create Account

            </button>

            <a href="{{ url('/login') }}" class="btn btn-secondary">

                Login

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

        $('#signupForm').submit(function (e) {

            e.preventDefault();

            $('.error-text').text('');

            $('#global-alert')
                .removeClass('alert-success alert-danger')
                .addClass('d-none')
                .text('');

            let button = $('#signupBtn');

            button.prop('disabled', true);

            button.text('Creating Account...');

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

                    button.text('Create Account');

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