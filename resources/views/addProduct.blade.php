@extends('layout')

@section('content')

    <div class="container mt-5">
        <div class="border border-primary rounded p-4 col-md-8 offset-md-2">
            <h1>Add Products</h1>
            
            <!-- FIXED: Always present in the DOM so jQuery AJAX can access it -->
            <div id="global-alert" class="alert alert-success d-none"></div>

            <form id="addProductForm" action="{{ route('addProduct') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group mb-3">
                    <label for="Name">Name</label>
                    <input type="text" class="form-control" id="Name" name="name" placeholder="Enter name"
                        value="{{ isset($name) ? $name : '' }}">
                    <p class="error-text text-danger" id="error-name"></p>
                </div>

                <div class="form-group mb-3">
                    <label for="detail">Details</label>
                    <input type="text" class="form-control" id="detail" name="detail" placeholder="Enter item details"
                        value="{{ isset($detail) ? $detail : '' }}">
                    <p class="error-text text-danger" id="error-detail"></p>
                </div>

                <div class="form-group mb-3">
                    <label for="image">Choose images:</label>
                    <input type="file" id="image" name="photos[]" class="form-control" accept="image/*" multiple>
                    <p class="error-text text-danger" id="error-photos"></p>
                </div>

                <button type="submit" class="btn btn-primary">
                    Add Products
                </button>

                <a href="{{ url('/product') }}" class="btn btn-secondary">
                    Back to List
                </a>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/bootstrap_bundel.js') }}"></script>
    <script src="{{ asset('js/buttons.js') }}"></script>
    <script src="{{ asset('js/ajax.js') }}"></script>
    <script src="{{ asset('js/sortable.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('#addProductForm').on('submit', function (e) {
                e.preventDefault();
                $('.error-text').text('');
                
                if ($('#global-alert').length) {
                    $('#global-alert').addClass('d-none').removeClass('alert-danger alert-success').text('');
                }

                let formData = new FormData(this);
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        if (response && response.success) {
                            if ($('#global-alert').length) {
                                $('#global-alert').removeClass('d-none').addClass('alert-success').text(response.message);
                            }

                            // FIXED: Target the raw DOM element index to invoke HTML Form Reset
                            if($('#addProductForm')[0]) {
                                $('#addProductForm')[0].reset();
                            }
                            
                            setTimeout(function () {
                                window.location.href = '/product';
                            }, 1500);
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                let targetKey = key.replace(/\..+/, '');
                                
                                // Clean up and handle nested multi-array error text mapping neatly
                                let currentText = $('#error-' + targetKey).text();
                                if(currentText === "") {
                                    $('#error-' + targetKey).text(value);
                                } else if(!currentText.includes(value)) {
                                    $('#error-' + targetKey).append(' ' + value);
                                }
                            });
                        } else {
                            if ($('#global-alert').length) {
                                $('#global-alert').removeClass('d-none').addClass('alert-danger').text('An unexpected error occurred.');
                            }
                        }
                    }
                });
            });
        });
    </script>
@endsection
