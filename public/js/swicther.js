const form = document.login_register_form;
const fd_regname = document.getElementById("fd_regname");
const fd_regpw = document.getElementById("fd_regpw");
const blogin = document.getElementById("log");
const brgster = document.getElementById("rgstr");
const sub_btn = document.getElementById("smbt");
const frgt_btn = document.getElementById("fg");
const all_e = document.querySelectorAll(".errormsg");




blogin.addEventListener("click", function() {
    state =  document.getElementById("mode").value;
    if(state == "register") {       
        
        for(i = 0; i < all_e.length; i ++){
           
            if(!all_e[i].classList.contains("hide")){
                all_e[i].classList.add("hide");
                all_e[i].innerText = "";
            }
        }

        brgster.classList.add("fdout");
        brgster.addEventListener("animationend", () => {
            brgster.classList.toggle("active");
            brgster.classList.remove("fdout");
        }, {once : true})

        fd_regname.classList.add("fdout");
        fd_regname.addEventListener("animationend", () => {
            fd_regname.classList.toggle("hide");
            fd_regname.classList.remove("fdout");
        }, {once : true})

        fd_regpw.classList.add("fdout");
        fd_regpw.addEventListener("animationend", () => {
            fd_regpw.classList.toggle("hide");
            fd_regpw.classList.remove("fdout");
        }, {once : true})

        frgt_btn.classList.add("fdin");
        frgt_btn.classList.toggle("hide");
        frgt_btn.addEventListener("animationend", () => {
            frgt_btn.classList.remove("fdin");
        }, {once : true})
        
        blogin.classList.toggle("active");
		sub_btn.value = "SIGN IN";
        document.getElementById("mode").value = "login";
    }
})

brgster.addEventListener("click", function(){
    state =  document.getElementById("mode").value;
    if(state == "login") {
        
        for(i = 0; i < all_e.length; i ++){
           
            if(!all_e[i].classList.contains("hide")){
                all_e[i].classList.add("hide");
                all_e[i].innerText = "";
            }
        }
        
        blogin.classList.add("fdout");
        blogin.addEventListener("animationend", () => {
            blogin.classList.toggle("active");
            blogin.classList.remove("fdout");
        }, {once : true})
        
        fd_regname.classList.add("fdin");
        fd_regname.classList.toggle("hide");
        fd_regname.addEventListener("animationend", () => {
            fd_regname.classList.remove("fdin");
        }, {once : true})

        fd_regpw.classList.add("fdin");
        fd_regpw.classList.toggle("hide");
        fd_regpw.addEventListener("animationend", () => {
            fd_regpw.classList.remove("fdin");
        }, {once : true})

        frgt_btn.classList.add("fdout");
        frgt_btn.addEventListener("animationend", () => {
            frgt_btn.classList.toggle("hide");
            frgt_btn.classList.remove("fdout");
        }, {once : true})

        brgster.classList.toggle("active");
		sub_btn.value = "CREATE AN ACCOUNT";
        document.getElementById("mode").value = "register";
    }
})