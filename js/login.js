$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        let email = $('#email').val();
        let password = $('#password').val();

        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ email: email, password: password }),
            success: function(response) {
                let res = JSON.parse(response);
                let $alert = $('#alertbox');

                if (res.status === 'success') {
                    localStorage.setItem('sessionToken', res.token);
                    $alert.removeClass('d-none alert-danger').addClass('alert-success').text('Login successful! Redirecting...');
                    setTimeout(() => { window.location.href = 'profile.html'; }, 1000);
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
