const cart = document.querySelector('.cart');
const main = document.querySelector('.main-content');
const nav = document.querySelector('.nav-bar');
const closecart = document.querySelector('.closeC');
const opencart = document.querySelector('.feature-cart');
const footer = document.querySelector('.footer');

function openCart () {
    cart.showModal();
    cart.classList.toggle('c-show');
    nav.classList.toggle('push');
    main.classList.toggle('push');
    footer.classList.toggle('push');
}

function closeCart () {
    cart.classList.toggle('c-show');
    nav.classList.toggle('push');
    main.classList.toggle('push');
    footer.classList.toggle('push');
    setTimeout(() => {
        cart.close()
    }, 250)
}

opencart.addEventListener('click', openCart);
closecart.addEventListener('click', closeCart);
cart.addEventListener('click',(e) => {
    if(e.target == cart){
        closeCart();
    }
})