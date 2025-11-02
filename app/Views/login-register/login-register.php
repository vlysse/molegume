<?=$renderer -> render('header')?>

<div class="alert-container">
    <div class="abox alert-error" style="display: none">
        <img src="/images/icons/cancel.svg" alt="not" width="20px" height="20px"/>
        <p class="alert-message">Message</p>
    </div>
    <div class="abox alert-success" style="display: none">
        <img src="/images/icons/check.svg" alt="yes" width="20px" height="20px"/>
        <p class="alert-message">Message</p>
    </div>
</div>

<div class="lg-rgst">
    <input type="button" value="LOG IN" class="active" id="log">
    <input type="button" value="REGISTER" id="rgstr">
</div>

<form class="login-register" action="/account/login" method="POST" name="login_register_form" id="log-reg">
    
    <div class="inpt-box  double hide" id="fd_regname">
        
        <div class="mini-inpt">
            <img src="/images/Icons/user1.svg" width="25px" height="25px">
            <input type="text" name="fname" placeholder="First Name" >
        </div>

        <div class="mini-inpt">
            <img src="/images/Icons/user1.svg" width="25px" height="25px">
            <input type="text" name="lname" placeholder="Last Name">
        </div>
        
    </div>

    <div class="errormsg hide" id="name_err"></div>

    <div class="inpt-box btmmrgn">
        <img src="/images/Icons/mail-142.svg" width="25px" height="25px">
        <input type="text" name="email" placeholder="Email">
    </div>
    
    <div class="errormsg hide" id="mailerr"></div>

    <div class="inpt-box btmmrgn">
        <img src="/images/Icons/lock.svg" width="25px" height="25px">
        <input type="password" name="password" placeholder="Password" style="letter-spacing: 0.125em;">
    </div>

    <div class="errormsg hide" id="passerr"></div>

    <div class="inpt-box hide" id="fd_regpw">
        <img src="/images/Icons/lock.svg" width="25px" height="25px">
        <input type="password" name="cpassword" placeholder="Confirm Password" style="letter-spacing: 0.125em;">
    </div>

    <div class="errormsg hide" id="cpasserr"></div>
    
    <span class="inpt-btn sbmit"><input type="submit" value="SIGN IN" id="smbt"></span>
    <span class="inpt-btn" id="fg"><input type="button" value="Forgot your password?"></span>
    <input id="mode" type="hidden" value="login"/>

</form>
<script src="/js/swicther.js"></script>
<script src="/js/validator.js"></script>
<?=$renderer -> render('footer')?>