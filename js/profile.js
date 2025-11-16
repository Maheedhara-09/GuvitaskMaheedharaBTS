$(document).ready(function() {
    let token = localStorage.getItem('sessionToken');
    if (!token) window.location.href = 'login.html';

    $.ajax({
        url: 'php/profile.php',
        type: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ token: token }),
        success: function(response) {
            let res = JSON.parse(response);
            let $alert = $('#alertbox');

            if (res.status === 'success') {
                $('#fullname').text(res.data.name);
                $('#email').text(res.data.email);
                $('#otherinfo').text(res.data.otherinfo || 'N/A');
            } else {
                $alert.removeClass('d-none alert-success').addClass('alert-danger').text(res.message);
                localStorage.removeItem('sessionToken');
                setTimeout(() => { window.location.href = 'login.html'; }, 1000);
            }
        },
        error: function() {
            $('#alertbox').removeClass('d-none alert-success').addClass('alert-danger').text('Something went wrong!');
        }
    });

    $('#logoutBtn').on('click', function() {
        localStorage.removeItem('sessionToken');
        window.location.href = 'login.html';
    });
});
