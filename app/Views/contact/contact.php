<?=$renderer->render('header')?>
    <div class="contact-container">
        <div class="contact-section">
            <div class="centered">
                <h1>Molégume</h1>
                <p><b>Email:</b> hello@molegume.mu</p>
                <p><b>Phone:</b> (+230)5918 1578</p>
            </div>
        </div>

        <div class="form-section">
            <form class="grided" action="" method="POST" onsubmit="return check_all()">
                <textarea placeholder="Message"></textarea>
                <p id="txt_error" class="error hide"></p>
                <div class="double-input">
                    <input type="text" name="uname" id="uname" placeholder="Name"/>
                    <input type="text" name="mail" id="mail" placeholder="Email"/>
                </div>
                <div class="double-input">
                    <p id="name_error" class="error hide"></p>
                    <p id="email_error"class="error hide"></p>
                </div>
                <input type="submit" value="SEND MESSAGE">
            </form>
        </div>
    </div>
    <script src="/js/msgvalidator.js"></script>
<?=$renderer->render('footer')?>