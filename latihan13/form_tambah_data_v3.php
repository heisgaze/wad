<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form menggunakan Ajax PHP</title>
</head>
<body>
    <form id="myForm">
        <label for="name">Nama:</label><br>
        <input type="text" id="name" name="name" placeholder="Masukkan Nama"><br><br>

        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email" placeholder="Masukkan Email"><br><br>

        <input type="button" id="submitBtn" value="Submit">
    </form>

    <div id="message"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
       if (errorMessage != '') {
    $('#message').html('<div style="color: red;">' + errorMessage + '</div>');
        } else {
    $.ajax({
        url: 'simpan_data.php',
        type: 'POST',
        data: {
            name: name,
            email: email
        },
        success: function(response) {
            $('#message').html(response);
            $('#name').val('');   // Kosongkan input nama
            $('#email').val('');  // Kosongkan input email
            loadUsers();          // Refresh daftar pengguna
        }
    });
}

    </script>
</body>
</html>
