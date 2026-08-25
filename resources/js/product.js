$(function () {
  $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function showAlert(message, type = 'success') {

        if ($('#global-alert').length) {

            $('#global-alert').removeClass('d-none alert-success alert-danger').addClass('alert-' + type).text(message).show();
            setTimeout(function () {
                $('#global-alert').fadeOut(function () {
                    $(this).removeClass('alert-success alert-danger').addClass('d-none').show();
                });
            }, 2500);
        }
    }

    setTimeout(function () {
        const alert = document.getElementById('global-alert');
        if (alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(function () {
                alert.remove();
            }, 500);
        }
    }, 4000);

    var table = $('#productTable').DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ajax: {
            url: window.location.href,
            type: 'GET'
        },
        columns: [
            {data: 'id',name: 'id'},
            {data: 'name',name: 'name'},
            {data: 'detail',name: 'detail'},
            {data: 'image',name: 'image',orderable: false,searchable: false},
            {data: 'action',name: 'action',orderable: false,searchable: false}
        ],
        saveState: true,
        saveDuration: -1
    });

    $('#search_id').on('keyup change', function () {
        table.column(0).search(this.value).draw();
    });

    $('#search_name').on('keyup change', function () {
        table.column(1).search(this.value).draw();
    });

    $('#search_detail').on('keyup change', function () {
        table.column(2).search(this.value).draw();
    });

    $('#mailIssue').click(function (e) {
        e.preventDefault();
        const mailUrl = $(this).attr('href');
        if (mailUrl) {
            $.ajax({
                url: mailUrl,
                type: 'POST',
                success: function (response) {
                    if (response.success) {
                        window.location.href = "mail";
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        }
    });

    $('#btn-export-excel').on('click', function (e) {
        e.preventDefault();
        const baseUrl = $(this).attr('href');
        if (baseUrl) {
            var searchTerm = table.search();
            var queryString = $.param({
                search: searchTerm
            });
            window.location.href = baseUrl + '?' + queryString;
        }
    });

    $(document).on('click', '.delete-btn', function () {
        if (!confirm('Delete this product?')) {
            return;
        }
        let id = $(this).data('id');
        $.ajax({
            url: '/delete/' + id,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    table.draw();
                    showAlert(response.message);
                }
            },
            error: function () {
                showAlert('Unable to delete product.', 'danger');
            }
        });
    });

    $('#importForm').on('submit', function () {
        const file = $('input[name="import_file"]').val();
        if (!file) {
            return;
        }
        $(this).find('button[type="submit"]').prop('disabled', true);
        Swal.fire({

            title: 'Import in Progress',
            text: 'Please wait while your file is being imported.',
            allowOutsideClick: false,
            allowEscapeKey: false,

            didOpen: () => {
                Swal.showLoading();
            }

        });
    });

    $('#logoutBtn').click(function (e) {
        e.preventDefault();
        const logoutUrl = $(this).attr('href');
        $.ajax({
            url: logoutUrl,
            type: 'GET',
            success: function (response) {
                if (response.success) {
                    window.location = response.redirect;
                }
            },

            error: function () {
                showAlert('Logout failed.', 'danger');
            }

        });

    });

});