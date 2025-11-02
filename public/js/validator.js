const fname =  document.login_register_form.fname;
const lname =  document.login_register_form.lname
const name_error = document.getElementById("name_err");
const name_rgx = /^[a-zA-Z]+([ '-][A-Za-z]+)*$/;

const mail = document.login_register_form.email;
const email_rgx = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
const mail_error = document.getElementById("mailerr");

const pw = document.login_register_form.password;
const pw2 = document.login_register_form.cpassword;
const pw_error = document.getElementById("passerr");
const pw2_error = document.getElementById("cpasserr");
const pw_rgx = /^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]/;



function name_chck() {
    
    if(fname.value.trim().length < 1 || lname.value.trim().length < 1) {
        
        name_error.innerText = "Names should not be empty and lastname should be at least 3 characters";
        if(name_error.classList.contains("hide")){
            name_error.classList.add("fdin");
            name_error.classList.toggle("hide");
            name_error.addEventListener("animationend", () => {
                name_error.classList.remove("fdin");
            }, {once : true})
        }        
        return false
    }else if(!name_rgx.test(fname.value.trim()) || !name_rgx.test(lname.value.trim())) {
        name_error.innerText = "Special charcters and digit are not allowed";    
        if(name_error.classList.contains("hide")) {
            name_error.classList.add("fdin")
            name_error.classList.toggle("hide");
            name_error.addEventListener("animationend", () => {
                name_error.classList.toggle("fdin");
            }, {once : true})
        }
        return false
    }else {
        if(!name_error.classList.contains("hide")){
            name_error.classList.add("fdout");
            name_error.addEventListener("animationend", () => {
            name_error.classList.add("hide");
            name_error.classList.remove("fdout");
        }, {once : true})
        }
        return true
    }

}

function mail_chck(){

    if(!email_rgx.test(mail.value)){
        
        mail_error.innerText = "Invalid Email";
        if(mail_error.classList.contains("hide")){
            mail_error.classList.add("fdin");
            mail_error.classList.toggle("hide");
            mail_error.addEventListener("animationend", () => {
                mail_error.classList.remove("fdin");
            })
        }
        return false
    } else {
        if(!mail_error.classList.contains("hide")){
            mail_error.classList.add("fdout");
            mail_error.addEventListener("animationend", () => {
                mail_error.classList.add("hide");
                mail_error.classList.remove("fdout");
            }, {once : true})    
        }
        return true;
    }
}
function pw_check(){
    if(pw.value.length < 8){
        pw_error.innerText = "enter your 8 character password"; 
        if(pw_error.classList.contains("hide")){
            pw_error.classList.add("fdin");
            pw_error.classList.toggle("hide");
            pw_error.addEventListener("animationend", () => {
                pw_error.classList.remove("fdin");
            }, {once : true})
        }
        return false
    }else {
        if(!pw_error.classList.contains("hide")){
            pw_error.classList.add("fdout");
            pw_error.addEventListener("animationend", () => {
                pw_error.classList.add("hide");
                pw_error.classList.remove("fdout");
            }, {once : true})    
        }
        return true;
    }
}
function pw1_check() {

    if(pw.value.length < 8){
        pw_error.innerText = "Password should be at least 8 characters"; 
        if(pw_error.classList.contains("hide")){
            pw_error.classList.add("fdin");
            pw_error.classList.toggle("hide");
            pw_error.addEventListener("animationend", () => {
                pw_error.classList.remove("fdin");
            }, {once : true})
        }
        return false

    }else if(!pw_rgx.test(pw.value)) {
        pw_error.innerText = "Password should contains at least 1 uppercase letter and digit";
        if(pw_error.classList.contains("hide")){
            pw_error.classList.add("fdin");
            pw_error.classList.toggle("hide");
            pw_error.addEventListener("animationend", () => {
                pw_error.classList.remove("fdin");
            }, {once : true})
        }
        return false

    }else {
        if(!pw_error.classList.contains("hide")){
            pw_error.classList.add("fdout");
            pw_error.addEventListener("animationend", () => {
                pw_error.classList.add("hide");
                pw_error.classList.remove("fdout");
            }, {once : true})    
        }
        return true;
    }
}

function conf_check(){
    
    if(pw.value != pw2.value) {
        pw2_error.innerText = "Passwords are not the same";
        if(pw2_error.classList.contains("hide")){
            pw2_error.classList.toggle("fdin");
            pw2_error.classList.toggle("hide");
            pw2_error.addEventListener("animationend", () => {
                pw2_error.classList.remove("fdin");
            }, {once : true})
        }    
        return false

    }else {
        if(!pw2_error.classList.contains("hide")){
            pw2_error.classList.add("fdout");
            pw2_error.addEventListener("animationend", () => {
                pw2_error.classList.add("hide");
                pw2_error.classList.remove("fdout");
            }, {once : true})    
        }
        return true;
    }
}

function pwlog() {

    if(pw.value.length < 1) {
        pw_error.innerText = "Enter your password";
        if (pw_error.classList.contains("hide")) {
            pw_error.classList.add("fdin");
            pw_error.classList.toggle("hide");
            pw_error.addEventListener("animationend", () => {
                pw_error.classList.remove("fdin");
            }, {once: true})
        }
        return false;
    } else {
        if(!pw_error.classList.contains("hide")){
            pw_error.classList.add("fdout");
            pw_error.addEventListener("animationend", () => {
                pw_error.classList.add("hide");
                pw_error.classList.remove("fdout");
            }, {once : true})
        }
        return true;
    }
}


function rg_chck() {

    if (!name_chck() || !mail_chck() || !pw1_check() || !conf_check()) {
        
        return false
    }
    return true

}



function lg_chck(){

    mail_chck();
    pw_check();
    
    if (!mail_chck() || !pw_check()) {
        return false
    }
    return true
}

$(document).ready(() => {
        $(document).on('submit','form[name="login_register_form"]', function (e) {
            e.preventDefault();
            state = document.getElementById("mode").value;
            if (state == "register") {
                name_chck();
                mail_chck();
                pw1_check();
                conf_check();
                if (!name_chck() || !mail_chck() || !pw1_check() || !conf_check()) {
                    return false
                } else {
                    console.log('in ajax')
                    let form_data = $('form[name="login_register_form"]').serialize();
                    console.log(form_data)
                    $.ajax({
                        url: "/account/register",
                        type: "POST",
                        data: form_data,
                        dataType: "json",
                        success: function (response) {
                            if (response.status == 'un-used') {
                                console.log('in failed');
                                $.ajax({
                                        url: "/account/push-register",
                                        type: "POST",
                                        data: form_data,
                                        dataType: "json",
                                        success: function (response) {
                                            console.log(response)
                                            if(response.status == "registered") {
                                                console.log('registered');
                                                $('.alert-success p').text('the user '+$('input[name="fname"]').val()+' '+$('input[name="lname"]').val()+' is successfully registered');
                                                $('.alert-success').fadeIn(2500);
                                                $('.alert-success').fadeOut(1500);
                                                setTimeout(() => {
                                                    window.location.href = '/account/login';
                                                },5000);
                                            } else {
                                                console.log('error')
                                                $('.alert-error p').text('An error occured');
                                                $('.alert-error').fadeIn(2500);
                                                $('.alert-error').fadeOut(1500);
                                            }
                                        },
                                        error: function () {
                                        console.error("Errorr :", status, error);
                                        console.error("Details : ", xhr.responseText);
                                        }
                                    }
                                )
                            } else {
                                $('.alert-error p').text('This email is already used');
                                $('.alert-error').fadeIn(2500);
                                $('.alert-error').fadeOut(1500);
                            }
                        },
                        error: function () {
                            console.error("Errorr :", status, error);
                            console.error("Details : ", xhr.responseText);
                        }
                    });
                }
            }
            else {
                mail_chck();
                pwlog();
                if (!mail_chck() || !pwlog()) {
                    return false;
                } else {
                    console.log('in ajax')
                    let form_data = $('input[name="email"],input[name="password"]').serialize();
                    console.log(form_data)
                    $.ajax({
                        url: '/account/login',
                        type: 'POST',
                        data: form_data,
                        dataType: 'json',
                        success: function (response) {
                            console.log(response);
                            if(response.status == 'error') {
                                if(response.input == 'email') {
                                    $('.alert-error p').text('incorrect email');
                                    $('.alert-error').fadeIn(2500);
                                    $('.alert-error').fadeOut(1500);
                                } else {
                                    $('.alert-error p').text('incorrect password');
                                    $('.alert-error').fadeIn(2500);
                                    $('.alert-error').fadeOut(1500);
                                }
                            } else {
                                window.location.replace('/')
                            }
                        },
                        error: function () {
                            console.log('error')
                        }
                    })
                }
            }

        });
    }
)