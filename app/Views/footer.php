</div>
            <div class="footer">
                <?php if(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) == '/' or parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) == '/about'): ?>
                <div class="srv-cont">

                    <div class="srv-tile">

                        <span class="center-img">

                            <img src="/images/icons/home-icon-silhouette-svgrepo-com.svg" width="80px" height="80px" alt="home">

                        </span>
                        <h2>Home Delivery</h2>
                        <p>Throughout the island!</p>

                    </div>

                    <div class="srv-tile middle">

                        <span class="center-img">

                            <img src="/images/icons/check-circle-svgrepo-com.svg" width="80px" height="80px" alt="home">

                        </span>
                        <h2>Quality Assurance</h2>
                        <p>Guaranted frehsness and top quality!</p>
                        <a href="/about" >About-Us</a>
                    </div>

                    <div class="srv-tile">

                        <span class="center-img">

                            <img src="/images/icons/delivery-svgrepo-com.svg" width="80px" height="80px" alt="home">

                        </span>
                        <h2>Fast Delivery</h2>
                        <p>We deliver the same day your order!</p>

                    </div>

                </div>
                <?php endif;?>
                <div class="footer-center">
                    <div class="center-container">
                        <div class="center-col">
                            <h4 class="col-title">Fresh by molegume</h4>
                            <ul class="footer-link">
                                <li><a href="">Terms of services</a></li>
                                <li><a href="">Privacy Policy</a></li>
                                <li><a href="">Refund Policy</a></li>
                                <li><a href="">Delivery Policy</a></li>
                            </ul>
                        </div>
                        <div class="center-col">
                            <h4 class="col-title">Quick Links</h4>
                            <ul class="footer-link">
                                <li><a href="/">Home</a></li>
                                <li><a href="/contact">About-us</a></li>
                                <li><a href="/about">Contact-Us</a></li>
                                <li><a href="/products">Products</a></li>
                            </ul>
                        </div>
                        <div class="center-col">
                            <h4 class="col-title">Products</h4>
                            <ul class="footer-link">
                                <li><a href="/products/bredes">Bredes</a></li>
                                <li><a href="/products/herbs">Fines herbs</a></li>
                                <li><a href="/products/fruits">Fruits</a></li>
                                <li><a href="/products/vegetables">Vegetables</a></li>
                            </ul>
                        </div>
                        <div class="center-col">
                            <h4 class="col-title">Talk to us on</h4>
                            <ul class="footer-social">
                                <li><a href="">facebook</a></li>
                                <li><a href="">instagram</a></li>
                                <li><a href="">whatsapp</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="footer-icons">
                    <div class="logo-center">
                        <a href=""><img src="/images/Icons/logo.svg" alt="logo" width="100px" height="100px"></a>
                    </div>
                    <div class="footer-socials">
                        <ul class="socials-list">
                            <li><a href=""><img src="/images/Icons/facebook.svg" alt="facebook" width="30px" height="30px"></a></li>
                            <li><a href=""><img src="/images/Icons/instagram.svg" alt="instagram" width="30px" height="30px"></a></li>
                            <li><a href=""><img src="/images/Icons/whatsapp.svg" alt="whatsapp" width="30px" height="30px"></a></li>
                        </ul>
                    </div>
                    <div class="contact-time">
                        <ul>
                            <li><div class="l-content"><img src="/images/Icons/alarm.svg" alt="time" height="30px" width="30px"> Mon - Fri:9:00am - 5:00pm</div></li>
                            <li><div class="l-content"><img src="/images/Icons/mail.svg" alt="mail" height="30px" width="30px"> hello@molegume.mu</div></li>
                        </ul>
                    </div>
                    <div class="copyright">
                        <p>Copyright © Fresh by Molegume - All rights reserved</p>
                    </div>
                </div>
            </div>
            <?php if(isset($_SESSION['username'])):?>
                <script src="/js/cart.js"></script>
            <?php endif;?>
            <script src="/js/ajx-cart.js"></script>
            <script src="/js/filter-prod.js"></script>
        </div>
    </body>
</html>