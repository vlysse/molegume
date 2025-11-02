<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mo legume</title>
        <script src="/js/jquery-3.7.1.js"></script>
        <link rel="stylesheet" href="/css/index.css">
        <link rel="stylesheet" href="/css/login-register.css">
        <link rel="stylesheet" href="/css/main.css">
        <link rel="stylesheet" href="/css/product-list.css">
        <link rel="stylesheet" href="/css/prod-admin-table.css">
        <link rel="stylesheet" href="/css/acc-admin-table.css">
        <link rel="stylesheet" href="/css/account.css">
        <link rel="stylesheet" href="/css/contact.css">
        <link rel="stylesheet" href="/css/about.css">
        <link rel="icon" href="/images/Icons/logo.svg">
    </head>
    <body>
        <div class="container">
            <dialog class="down search-bar">
                <div class="content">
                    <div class="button">
                        <img src="/images/Icons/close.svg" width="46px" height="46px" alt="close" class="closeM">
                        <h2>Search</h2>
                    </div>
                    <div class="input">
                        <form action="action.php" method="GET" onsubmit="">
                            <input type="text" name="search" id="search" placeholder="Enter keyword to search">
                            <button type="submit"><img src="/images/Icons/search.svg" width="24px" height="24px"></button>
                        </form>
                    </div>
                </div>
            </dialog>
            <div class="nav-bar">
                <div class="mini">
                    <div class="mail">
                        <img src="/images/Icons/mail.svg" width="24px" height="24px" alt="mail"/>
                        <p>hello@molegume.mu<p>
                    </div>
                    <div class="socials">
                        <img src="/images/Icons/facebook.svg" width="24px" height="24px" alt="facebook"/>
                        <img src="/images/Icons/instagram.svg" width="24px" height="24px" alt="instagram"/>
                        <img src="/images/Icons/whatsapp.svg" width="24px" height="24px" alt="whatsapp"/>
                    </div>
                </div>
                <div class="main">
                    <div class="logo">
                        <img src="/images/Icons/logo.svg" alt="logo" width="116px" height="116px"/>
                        <p><span>Fresh </span></p>
                    </div>
                    <div class="links">
                        <ul>
                            <li><a href="/">Home</a></li>
                            <li class="hove">
                                <a class="sub" href="">Products<img src="/images/Icons/arrow drop.svg" width="24px" height="24px"></a>
                                <ul class="sub-links">
                                    <li><a href="/products/bredes">Bredes & Salad</a></li>
                                    <li><a href="/products/herbs">Fines herbs</a></li>
                                    <li><a href="/products/fruits">Fruits</a></li>
                                    <li><a href="/products/vegetables">Vegetables</a></li>
                                </ul>
                            </li>
                            <?php if(isset($_SESSION['admin'])){?>
                                    <li class="hove">
                                        <a class="sub" href="">Admin<img src="/images/Icons/arrow drop.svg" width="24px" height="24px"></a>
                                        <ul class="sub-links">
                                            <li><a href="/admin/products">Manage Products</a></li>
                                            <li><a href="/admin/accounts">Manage Account</a></li>
                                        </ul>
                                    </li>
                            <?php }?>
                            <li><a href="/about">About-us</a></li>
                            <li><a href="/contact">Contact-Us</a></li>
                        </ul>
                    </div>
                    <div class="features">
                        <div class="feature-search"><img src="/images/Icons/search.svg" width="34px" height="34px" alt="feature"></div>
                        <?php if(isset($_SESSION['username'])):?>
                        <div class="feature-cart">
                            <img src="/images/Icons/cart.svg" width="34px" height="34px" alt="feature">
                            <div class="counter">0</div>
                        </div>
                        <?php endif;?>
                        <div class="feature-session">
                            <img src="/images/Icons/user.svg" width="40px" height="40px" alt="feature">
                            <div class="session-links">
                                <?php if(!isset($_SESSION['username'])):?>
                                <a href="/account/login">Login</a>
                                or <br/>
                                <a href="/account/login">Register</a>
                                <?php else:?>
                                <a href="/account"><?=explode(' ',$_SESSION['username'])[0]?></a>
                                <br/>
                                    <a href="/account"><?=explode(' ',$_SESSION['username'])[1]?></a>
                                <?php endif;?>
                            </div>
                            <?php if(isset($_SESSION['username'])):?>
                            <a class="logout" href="/logout"><img src="/images/icons/logout.svg" width="40px" height="40px" alt="logout"></a>
                            <?php endif;?>
                        </div>
                    </div>
                </div>
            </div>
            <dialog class="cart">
                <div class="content">
                    <div class="cart-header">
                        <h3>SHOPING CART</h3>
                        <img src="/images/Icons/close.svg" width="24px" height="24px" class="closeC">
                    </div>
                    <div class="cart-list">
                    </div>
                    <div class="form-wrapper">
                        <form class="cart-total" method="GET" action="/cart/checkout">
                            <div class="total">
                                <div class="sub-t">SUBTOTAL</div>
                                <div class="t-number">100.00</div>
                            </div>
                            <div class="message">important: the minimum order ammount is RS500</div>
                            <a href="">VIEW CART</a>
                            <button type="submit">PROCEED TO CHECKOUT</button>
                        </form>
                    </div>
                </div>
            </dialog>
            <script src="/js/search-bar.js"></script>
            <div class="main-content">