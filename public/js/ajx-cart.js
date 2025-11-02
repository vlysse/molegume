$(document).ready(() => {

    function pushcart(name) {
        let toSendData = 'product='+encodeURIComponent(name);
        $.ajax({
            url: "/cart/push",
            type: "POST",
            data: toSendData,
            dataType: "json",
            success: function (response) {
                //console.log(response)
            },
            error: function () {
                console.log('error occured')
            }

        })

    }

    function popcart(name) {
        let toSendData = "product="+encodeURIComponent(name)
        $.ajax({
            url: "/cart/pop",
            type: "POST",
            data: toSendData,
            dataType: "json",
            success: function (response) {
                //console.log(response)
            },
            error: function () {
                console.log('error occured')
            }
        })
    }

    function remove(name) {
        let toSendData = "product="+encodeURIComponent(name)
        $.ajax({
            url: "/cart/delete",
            type: "POST",
            data: toSendData,
            dataType: "json",
            success: function (response) {
                //console.log(response)
            },
            error: function () {
                console.log('error occured')
            }
        })
    }

    function fillcart(data) {
        let count = 0;
        let total = 0;
        $('.cart-list').html('');
        if(data != null) {
            data.forEach( product => {
                let image = product.image;
                image = image.split('\\');
                let idx = image.indexOf('public');
                if(idx !== -1) {
                    image.splice(idx,1);
                }
                image = image.join('\\');
                let html = `<div class="item">
                            <form action="Vx\\cart.php" method="POST">
                                <img src="${image}" width="100px" height="100px">
                                <div class="prod-info">
                                    <div class="prod-name">${product.prod_name}</div>
                                    <div class="prod-unit">${product.prod_unit}</div>
                                    <div class="prod-price">${product.price}</div>
                                    <div class="inputs">
                                        <button type="button" name="option" value="subs">-</button>
                                        <input type="number" min="1" disabled value="${product.userquantity}">
                                        <button type="button" name="option" value="add">+</button>
                                    </div>
                                </div>
                                <button type="button" name="remove"><img src="/images/Icons/close.svg" width="20px" height="20px"></button>
                            </form>
                        </div>`;
                $('.cart-list').append(html);
                total += product.price * product.userquantity;
                count += 1;
                });
            $('.t-number').html(total);
            $('.counter').html(count);
            if ($('.form-wrapper').is(':hidden')) {
                $('.form-wrapper').show();
            }

        } else {
            html = `<p style="text-align: center">Your cart is currently empty</p>`
            $('.cart-list').html('');
            $('.cart-list').html(html);
            $('.form-wrapper').hide();
        }
        $('.counter').html(count);
    }

    function getcart() {
        $.get({
            url: '/cart/get',
            dataType: 'json',
            success: function (response) {
                fillcart(response);
            },
            error: function () {
                console.log('error occured');
            }
        });
    }

    $('.feature-cart').on('click', function() {
        getcart();
    });

    $(document).on('click', 'button.add-to-cart',function () {
        let name = $(this).siblings('a.prod-name').text();
        if($('a.logout')[0] == undefined) {
            window.location.href = '/account/login'
        } else {
            pushcart(name);
            getcart();
            openCart();
        }
    })

    $(document).on('click', '.prod-info button[value="add"]', function() {
        let name = $(this).closest('.prod-info').find('.prod-name').text();
        pushcart(name);
        getcart();
    });

    $(document).on('click', '.prod-info button[value="subs"]', function () {
        let name = $(this).closest('.prod-info').find('.prod-name').text();
        popcart(name);
        getcart();
    })

    $(document).on('click', 'form button[name="remove"]', function () {
       let name = $(this).siblings('.prod-info').find('.prod-name').text();
       remove(name);
       getcart();
    })

    if($('a.logout')[0] != null) {
        getcart();
    }

    $(document).on('submit', 'form.cart-total', function (e) {
        if(Number($('.t-number').html()) < 500) {
            e.preventDefault();
            $('.message').css('color', 'red');
            setTimeout(function () {
                $('.message').css('color', 'black');
            }, 1500);
        }
    })
})