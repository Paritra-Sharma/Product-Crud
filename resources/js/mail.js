
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

   
    function showAlert(message, type = "success") {

        $('#global-alert').removeClass('d-none alert-success alert-danger alert-warning').addClass('alert-' + type).html(message).fadeIn();

        setTimeout(function () {
            $('#global-alert').fadeOut(function () {
                $(this).removeClass('alert-success alert-danger alert-warning').addClass('d-none').show();
            });
        }, 3000);
    }

  
    function clearErrors() {
        $('.error-text').text('');
    }

    function resetButton() {
        $('#button') .prop('disabled', false).html('<i class="fa-solid fa-paper-plane"></i> Send Mail');
    }


    $('#mailForm').submit(function (e) {
        e.preventDefault();
        clearErrors();

        let ajaxUrl = $(this).data('url');

        let formData = new FormData(this);

        $('#button').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Sending...');

        $.ajax({

            url: ajaxUrl,

            type: "POST",

            data: formData,

            processData: false,

            contentType: false,

            success: function (response) {

                resetButton();

                if (response.success) {

                    showAlert(response.message, "success");

                    setTimeout(function () {

                        window.location.href = response.redirect;

                    }, 2000);

                }
                 else
                {

                    showAlert(response.message, "danger");

                }

            },
                    error: function (xhr) {
                        resetButton();
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                let targetKey = key.replace(/\..+/, '');
                                $('#error-' + targetKey).text(value[0]);
                            });
                        } else {
                            alert('An unexpected error occurred.');
                        }

                    }
                
           

        });

    });
});

