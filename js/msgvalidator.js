const msg = document.getElementsByTagName("textarea")[0];
const msg_err = document.getElementById("txt_error");

function check_msg(){
    if(msg.value.trim().length == 0){
        msg_err.innerText = "You cannot send blank messages"
        if(msg_err.classList.contains("hide")){
            msg_err.classList.toggle("hide");
        }
        return false
    }else if(msg.value.length < 15){
        msg_err.innerText = "Your message is too short"
        if(msg_err.classList.contains("hide")){
            msg_err.classList.toggle("hide");
        }
        return false
    }else {
        if(!msg_err.classList.contains("hide")){
            msg_err.classList.toggle("hide");
        }
        return true
    }
}

const uname = document.getElementById("uname");
const uname_err = document.getElementById("name_error");
const name_rgx = /^[a-zA-Z]+([ '-][A-Za-z]+)*$/;

function check_name(){
    if(uname.value.trim().length == 0){
        uname_err.innerText = "You cannot send blank messages";
        if(uname_err.classList.contains("hide")){
            uname_err.classList.toggle("hide");
        }
        return false
    }else if(!name_rgx.test(uname.value)){
        uname_err.innerText = "Name should not contain digits and special charcater";
        if(uname_err.classList.contains("hide")){
            uname_err.classList.toggle("hide");
        }
        return false
    }else {
        if(!uname_err.classList.contains("hide")){
            uname_err.classList.toggle("hide");
        }
        return true
    }
}

const email = document.getElementById("mail");
const email_error = document.getElementById("email_error");
const email_rgx = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

function check_mail(){
    if(!email_rgx.test(email.value)){
        email_error.innerText = "Invalid Email";
        if(email_error.classList.contains("hide")){
            email_error.classList.toggle("hide");
        }
        return false
    }else {
        if(!email_error.classList.contains("hide")){
            email_error.classList.toggle("hide");
        }
        return true
    }
}


function check_all(){
    check_msg();
    check_name();
    check_mail();
    if(!check_msg() || !check_name() || !check_mail()){
        return false
    }else{
        return true
    }
}