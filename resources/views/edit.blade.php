@extends('layout')
@section('content')
    <div class="container mt-5">
        <div class="border border-primary rounded p-4 col-md-8 offset-md-2">
            <h1>Edit Product</h1>

            @if(isset($product))
                <div id="global-alert" class="alert alert-success d-none"></div>
            @endif

            <form id="editProductForm" action="{{ route('edit', isset($product) ? $product->id : 0) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                @method('put')
                <div class="form-group mb-3">
                    <label for="Name">Name</label>
                    <input type="text" class="form-control" id="Name" name="name" placeholder="Enter name"
                        value="{{ isset($product) ? $product->name : '' }}">
                    <p class="error-text text-danger" id="error-name"></p>
                </div>
                <div class="form-group mb-3">
                    <label for="detail">Details</label>
                    <input type="text" class="form-control" id="detail" name="detail" placeholder="Enter item details"
                        value="{{ isset($product) ? $product->detail : '' }}">
                    <p class="error-text text-danger" id="error-detail"></p>
                </div>
                <div class="mb-3">
                    <label>Old Images (Optional):</label>
                    <div class="d-flex flex-wrap gap-3 mt-2">
                        @if(isset($product) && isset($product->photos))
                            @foreach($product->photos as $photo)
                                <div class="position-relative image-container" id="photo-{{ $photo->id }}">
                                    <img src="{{ asset('storage/' . $photo->image_path) }}"
                                        alt="{{ isset($product) ? $product->name : '' }}" width="100" class="img-thumbnail">
                                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 delete-photo"
                                        data-id="{{ $photo->id }}">
                                        &times;
                                    </button>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label for="image">Upload New Image (Optional):</label>
                    <input type="file" class="form-control" name="photos[]" id="image" accept="image/*" multiple>
                    <p class="error-text text-danger" id="error-photos"></p>
                </div>
                <button type="submit" class="btn btn-primary">
                    Update
                </button>
                <a href="{{ url('/product') }}" class="btn btn-secondary">
                    Cancel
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
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#editProductForm').on('submit', function (e) {
                e.preventDefault();
                $('.error-text').text('');
                if ($('#global-alert').length) {
                    $('#global-alert').addClass('d-none').text('');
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
                                $('#global-alert').removeClass('d-none').text(response.message);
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
                                $('#error-' + targetKey).text(value[0]);
                            });
                        }
                    }
                });
            });
            $('.delete-photo').on('click', function () {
                let photoId = $(this).data('id');
                let container = $('#photo-' + photoId);
                if (confirm('Are you sure you want to delete this image?')) {
                    $.ajax({
                        url: '/product/photo/' + photoId,
                        type: 'DELETE',
                        success: function (response) {
                            if (response && response.success) {
                                if (container.length) {
                                    container.fadeOut(300, function () {
                                        $(this).remove();
                                    });
                                }
                            } else {
                                alert('Something went wrong!');
                            }
                        },
                        error: function () {
                            alert('Error: Could not delete image.');
                        }
                    });
                }
            });
        });
    </script>
@endsection