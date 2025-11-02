$(document).ready(() => {
    $(document).on('submit','form[name="login_register_form"]', function (e) {
        e.preventDefault();
        let form_data = $('form[name="login_register_form"]').serialize();
        $.ajax({
            url: "/account/login",
            type: "POST",
            data: form_data,
            dataType: "json",
            succes: function (response) {
                console.log(response);
            },
            error: function () {
                console.error("Errorr :", status, error);
                console.error("Details : ", xhr.responseText);
            }
        });
    });
    }
)