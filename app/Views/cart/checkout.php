<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>checkout</title>
        <link rel="stylesheet" href="/css/checkout.css">
    </head>
    <body>
        <div class="checkout-container">
            <div class="checkout-form">
                <div class="account">
                    <p>Account</p>
                    <p class="username"><?=$_SESSION['email']?></p>
                    <a href="/logout">Log out</a>
                </div>
                <form method="POST" action="/cart/checkout">
                    <div class="delivery-info">
                        <h2>Delivery</h2>
                        <div class="checkout-form-group">
                            <label for="country">Country/Region</label>
                            <select name="country" id="country">
                                <option value="mauritius">🇲🇺 Mauritius</option>
                                <option value="madagascar">🇲🇬 Madagascar</option>
                            </select>
                            <img src="/images/icons/dropdown.svg" width="16px" height="16px" alt="dropdown">
                        </div>
                        <div class="name-input">
                            <div class="checkout-form-group name">
                                <label for="fname">Last Name</label>
                                <input type="text" name="fname" id="fname" value="<?=explode(' ',$_SESSION['username'])[0]?>" disabled>
                            </div>
                            <div class="checkout-form-group name">
                                <label for="lname">First Name</label>
                                <input type="text" name="lname" id="lname" value="<?=explode(' ',$_SESSION['username'])[1]?>" disabled>
                            </div>
                        </div>
                        <div class="checkout-form-group">
                            <label for="address" style="display: none">Adress</label>
                            <input type="text" name="address" id="address" placeholder="Adress" required>
                        </div>
                        <div class="checkout-form-group">
                            <label for="opt-address" style="display: none">Appartement,suite,etc. (optional)</label>
                            <input type="text" name="opt-address" id="opt-address" placeholder="Appartement,suite,etc. (optional)">
                        </div>
                        <div class="checkout-form-group">
                            <label for="phone" style="display: none">Phone</label>
                            <input type="text" name="phone" id="phone" placeholder="Phone">
                        </div>
                    </div>
                    <div class="payement-info">
                        <h2>Payement</h2>
                        <div class="checkout-form-group radio-group">
                            <div class="juice-zone">
                                <div class="radio-button-zone check-zone">
                                    <label for="payement-juice">
                                        <input id="payement-juice" type="radio" name="payment" value="juice" checked>
                                        <span class="ball"></span>
                                    </label>
                                    <p class="label">Juice</p>
                                </div>
                                <div class="-info z-show">
                                    <div>
                                        <p>- Pay to Mobile on 57658252</p>
                                        <p>- Always add your order number/id as reference in your Juice transaction.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bank-zone">
                                <div class="radio-button-zone">
                                    <label for="payement-bank">
                                        <input id="payement-bank" type="radio" name="payment" value="bank">
                                        <span class="ball"></span>
                                    </label>
                                    <p class="label">Bank Transfert</p>
                                </div>
                                <div class="-info" style="border-bottom: none">
                                    <div>
                                        <p>MCB account : 000440856396</p>
                                        <p>IBAN : MU87 MCBL 0905 0004 4085 6396 000 MUR</p>
                                        <p>- Always add your order number/id as reference in your Bank transaction.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="checkout-form-group" style="margin-top: 16px; border: none">
                        <button>Complete order</button>
                    </div>
                </form>
            </div>
            <div class="checkout-info">
                <div class="bill-header">
                    <div class="logo">
                        <img src="/images/Icons/logo.svg" alt="logo" width="116px" height="116px"/>
                        <p><span>Fresh </span></p>
                    </div>
                    <a class="shoping" href="/"><img src="/images/icons/shopping-bag.svg" width="24px" height="24px" alt="return-to-shopping"></a>
                </div>
                <div class="bill-body">
                    <div class="bill-prod-info">
                        <?php foreach ($params['products'] as $product):?>
                            <div class="line">
                                <div class="prod-img-qt-name-unit">
                                    <div class="prod-img-qt">
                                        <img src="<?=$product['info']->getImageDirectory()?>" width="64px" height="64px" alt="prod">
                                        <p class="prod-qt"><?=$product['quantity']?></p>
                                    </div>
                                    <div>
                                        <p class="prod-name"><?=$product['info']->getName()?></p>
                                        <p class="prod-unit"><?=$product['info']->getUnit()?></p>
                                    </div>
                                </div>
                                <p class="prod-price"><?=$product['info']->getPrice()?></p>
                            </div>
                        <?php endforeach;?>
                    </div>
                    <div class="bill-total">
                        <div class="sub-total">
                            <p>Subtotal .<span class="item-count"><?=count($params['products'])?></span> items</p>
                            <?php
                              $total = 0;
                              foreach ($params['products'] as $product){
                                  $total += $product['info']->getPrice() * $product['quantity'];
                              }
                             ?>
                            <p class="total-number"><span class="devise">MUR</span> Rs <?=$total?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="/js/jquery-3.7.1.js"></script>
        <script src="/js/checkout.js"></script>
    </body>
</html>
