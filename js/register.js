$(document).ready(function() {
    $('#registerForm').on('submit', function(e) {
        e.preventDefault();

        let name = $('#name').val();
        let email = $('#email').val();
        let password = $('#password').val();

        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ name: name, email: email, password: password }),
            success: function(response) {
                let res = JSON.parse(response);
                let $alert = $('#alertbox');

                if (res.status === 'success') {
                    $alert.removeClass('d-none alert-danger').addClass('alert-success').text(res.message + ' Redirecting to login...');
                    setTimeout(() => { window.location.href = 'login.html'; }, 1500);
                } else {
                    $alert.removeClass('d-none alert-success').addClass('alert-danger').text(res.message);
                }
            },
            error: function() {
                $('#alertbox').removeClass('d-none alert-success').addClass('alert-danger').text('Something went wrong!');
            }
        });
    });
});
