    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function showAlert(message, type = 'success') {
            $('#global-alert')
                .removeClass('d-none alert-success alert-danger')
                .addClass('alert-' + type)
                .text(message);
            setTimeout(function () {
                $('#global-alert').fadeOut(function () {
                    $(this)
                        .removeClass('alert-success alert-danger')
                        .addClass('d-none')
                        .show();
                });
            }, 2500);
        }
       
    });
