$(document).ready(function () {
    const pwRegex = /^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]/;

    const actPass = document.querySelector('#current-password');
    const newPass = document.querySelector('#change-password');
    const confPass = document.querySelector('#confirm-password');

    const actErr = document.querySelector('#current-error');
    const newErr = document.querySelector('#change-error');
    const confErr = document.querySelector('#confirm-error');

    $('span').on('click', function () {
        if($(this).html() === 'show') {
            $(this).siblings('input').attr('type','text');
            $(this).html('hide');
        } else {
            $(this).siblings('input').attr('type','password');
            $(this).html('show');
        }
    })

    function changePass(new_password) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '/account/changepass', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response[0]) {
                    $('.message').fadeIn(1500).fadeOut(1500);
                }
            }
        };

        xhr.send('password=' + encodeURIComponent(new_password));
    }

    $('form[name="change-password"]').on('submit', function (e) {
        e.preventDefault();

        let isValid = true;

        if(actPass.value == '') {
            $(actErr).html('Password is empty');
            $(actErr).fadeIn(1500);
            $(actErr).fadeOut(1500);
            isValid = false;
        }

        if(newPass.value.length < 8) {
            $(newErr).html('Password must be at least 8 characters');
            $(newErr).fadeIn(1500);
            $(newErr).fadeOut(1500);
            isValid = false
        } else if(!pwRegex.test(newPass.value)) {
            $(newErr).html('Password should contains at least 1 uppercase letter and digit');
            $(newErr).fadeIn(1500);
            $(newErr).fadeOut(1500);
            isValid = false;
        }

        if(newPass.value !== confPass.value) {
            $(confErr).html("Passwords don't match");
            $(confErr).fadeIn(1500);
            $(confErr).fadeOut(1500);
            isValid = false;
        }

        if(isValid) {
            $.post({
                url: '/account/checkpass',
                data: {
                    password : actPass.value
                },
                dataType: 'json',
                success: function (response) {
                    if(!response[0]) {
                        $('#current-error').html('password is incorrect').fadeIn(1000).fadeOut(1500);
                    } else {
                        if($('#current-password').val() !== $('#change-password').val()) {
                            changePass($('#change-password').val())
                        } else {
                            $('#change-error').html('new password has to be different from current password').fadeIn(1000).fadeOut(1500);
                        }
                    }
                }
            })
        }
    })
})