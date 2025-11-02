<?=$renderer->render('header')?>
    <fieldset>
        <legend>My Account</legend>
        <div class="account-info-container">
            <div class="account-details">
                <h3>Account Details</h3>
                <h4><?= $_SESSION['username'] ?></h4>
                <p><?= $_SESSION['email'] ?></p>
            </div>
            <div class="account-password-form">
                <div class="message" style="display: none"> <img src="/images/icons/check.svg" width="18px" height="18px" alt="ok"> Your password has been changed </div>
                <form name="change-password" action="/account/changepass" method="POST">
                    <h2>Change Password</h2>
                    <div class="password-form-group">

                        <div class="input">
                            <input type="password" name="current-password" id="current-password" placeholder="Enter your actual password">
                            <span class="show">show</span>
                        </div>
                        <p class="form-error" id="current-error" style="display:none;"></p>
                    </div>
                    <div class="password-form-group">

                        <div class="input">
                            <input type="password" name="change-password" id="change-password" placeholder="Enter your new password">
                            <span class="show">show</span>
                        </div>
                        <p class="form-error" id="change-error" style="display:none;"></p>
                    </div>
                    <div class="password-form-group">

                        <div class="input">
                            <input type="password" name="confirm-password" id="confirm-password" placeholder="Confirm your new password">
                            <span class="show">show</span>
                        </div>
                        <p class="form-error" id="confirm-error" style="display:none;"></p>
                    </div>
                    <div class="pw-button">
                        <input type="submit" value="change-password">
                    </div>
                </form>
            </div>
        </div>
        <div class="order-container">
            <h2>Order History</h2>
            <?php if(count($params['orders']) > 0): ?>
            <table>
                <thead>
                    <th>Order Date</th>
                    <th>Order Number</th>
                    <th>To Deliver at</th>
                    <th>Payment Method</th>
                    <th>Total</th>
                </thead>
                <tbody>
                <?php foreach ($params['orders'] as $order): ?>
                <tr>
                    <td><?=date('Y-m-d',strtotime($order['order_date']))?></td>
                    <td class="order"><?=$order['order_id']?></td>
                    <td><?=$order['address']?></td>
                    <td><?=$order['payment']?></td>
                    <td><?=$order['total']?>Rs</td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif;?>
        </div>
        <div class="order-history">

        </div>
        <script src="/js/account.js"></script>
    </fieldset>
<?=$renderer->render('footer')?>