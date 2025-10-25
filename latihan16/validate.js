$(document).ready(function() {
    function loadData() {
        $.ajax({
            url: 'read.php',
            type: 'GET',
            success: function(response) {
                $('#dataDemo').html(response);
                $('#formDemo').hide();
            }
        });
    }

    loadData();

    $(document).on('click', '.addBtn', function() {
        $('#formDemo').show();
    });

    function validateForm() {
        let isValid = true;
        let nama = $('#name').val();
        let email = $('#email').val();

        if (nama === "") {
            $('#errorName').html('Nama harus diisi.');
            isValid = false;
        } else {
            $('#errorName').html('');
        }

        if (email === "") {
            $('#errorEmail').html('Email harus diisi.');
            isValid = false;
        } else {
            $('#errorEmail').html('');
        }

        return isValid;
    }

    $('#formDemo').on('submit', function(e) {
        e.preventDefault();

        if (validateForm()) {
            var formData = $(this).serialize();
            $.ajax({
                url: 'create.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#statusMessage').html(response);
                    $('#statusMessage').css({
                        'background-color': 'green',
                        'color': 'white'
                    }).fadeIn();
                    $('#formDemo')[0].reset();
                    loadData();
                }
            });
            setTimeout(function() {
                $('#statusMessage').fadeOut();
            }, 5000);
        }
    });

    $(document).on('click', '.editBtn', function() {
        $('#formDemo').show();
        var id = $(this).data('id');
        var nama = $(this).data('name');
        var email = $(this).data('email');

        $('#id').val(id);
        $('#name').val(nama);
        $('#email').val(email);
    });

    $(document).on('click', '.deleteBtn', function() {
        var id = $(this).data('id');
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                url: 'delete.php',
                type: 'POST',
                data: {
                    id: id
                },
                success: function(response) {
                    $('#statusMessage').html(response);
                    loadData();
                }
            });
        }
    });
});