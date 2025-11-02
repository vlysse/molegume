<!DOCTYPE html>
<html>
    <head>
        <title>Order Proccessed</title>
        <style>
            :root {
                --primary-clr: #0da200;;
                --sg-background:#F7F5F3;
                --sg-color: #12620b;
                --sg-color-darker: #124a2f;
                --number: #f6af14;
                --svg-primary-clr: invert(41%) sepia(14%) saturate(6315%) hue-rotate(82deg) brightness(100%) contrast(103%);
                --svg-secondary-clr:invert(21%) sepia(22%) saturate(1399%) hue-rotate(99deg) brightness(99%) contrast(92%);
                --svg-secondary-clear-clr:invert(23%) sepia(99%) saturate(808%) hue-rotate(79deg) brightness(96%) contrast(94%);
                --svg-black-clr: invert(0%) sepia(0%) saturate(21%) hue-rotate(283deg) brightness(106%) contrast(102%);
                --shad: 0px 3px 20px 0px #c3c0c0;
                --grey-line: #7b7a79;
                --alertPrimary: #ccf2ff;
                --alertSecondary: #E2E3E3;
                --alertWarning: #ffff99;
                --alertError: #ffb3b3;
                --alertSuccess: #d6f5d6;
            }
            body{
                margin: 0;
                padding: 0;
                font-family: 'Segoe UI', sans-serif;
            }
            .title {
                width: 1200px;
                margin: 0 auto;
                margin-top: 200px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                .hide {
                    opacity: 0;
                }
                h1 {
                    text-align: center;
                }
                h2 {
                    text-align: center;
                    transition: all 0.25s ease-in-out;
                }
                img {
                    filter: var(--svg-primary-clr);
                    margin: 0 auto;
                    transition: all .25s ease-in-out;
                }
                a {
                    width: 200px;
                    height: 150px;
                    text-decoration: none;
                    text-align: center;
                    margin: 0 auto;
                    margin-top: 18px;
                    font-size: 42px;
                    border: 1px solid transparent;
                    border-radius: 30%;
                    color: white;
                    background-color: var(--primary-clr);
                    transition: all .25s ease-in-out;
                }
                a:hover {
                    background-color: var(--sg-color-darker);
                }

            }
        </style>
    </head>
    <body>
        <div class="title">
            <h1>Thank you!</h1>
            <h2 class="hide">Your Order is beign processed</h2>
            <img class="hide" src="/images/icons/check.svg" width="64px" height="64px" alt="ok">
        </div>
        <script>
            setTimeout(function () {
                document.querySelector('h2').classList.toggle('hide')
            },1000);
            setTimeout(function () {
                document.querySelector('img').classList.toggle('hide')
            },2000);
            setTimeout(function () {
                window.location.replace('/');
            },3500);
        </script>
    </body>
</html>