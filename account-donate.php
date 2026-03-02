<!doctype html>
<html lang="eu">
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="format-detection" content="telephone=no">
	<link rel="profile" href="https://gmpg.org/xfn/11">
    <title>Donate</title>
    <link rel="stylesheet" href="assets/css/jquery.arcticmodal-0.3.css" media="all">
    <link rel="stylesheet" href="assets/css/animate.min.css" media="all">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.2/themes/base/jquery-ui.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/jQuery-ui-Slider-Pips/1.10.0/jquery-ui-slider-pips.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="assets/css/main.min.css" media="all">
    <link rel="stylesheet" href="assets/css/dashboard.min.css" media="all">
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <link rel="icon" href="assets/img/favicon.svg">
    <link rel="apple-touch-icon" href="assets/img/favicon.png">
    <meta name="robots" content="noindex">
</head>

<body> 


<section class="account">
    <div class="account-nav">
        <div class="account-nav-head">
            <a href="#" class="logo">
                <img src="assets/img/logo.svg" alt="logo">
            </a>
            <div class="menu-account-btn close"></div>
        </div>
        <div class="account-nav-list">
            <span class="body-12mu">Выберите сервер</span>
            <form action="#">
                <div class="custom-select">
                    <select class="form-input">
                        <option value="1" selected>SEASON 2 (NEW)</option>
                        <option value="2">SEASON 1</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="account-nav-devider"></div>
        <div class="account-nav-list">
            <span class="body-12mu">личный кабинет</span>
            <a href="#" class="account-nav-list-item">
                <img src="assets/img/nav-icon1.svg" class="svg" alt="">
                <p class="body-16mp">Главная страница</p>
            </a>
            <a href="#" class="account-nav-list-item">
                <img src="assets/img/nav-icon2.svg" class="svg" alt="">
                <p class="body-16mp">Мои персонажи</p>
            </a>
            <a href="#" class="account-nav-list-item">
                <img src="assets/img/nav-icon3.svg" class="svg" alt="">
                <p class="body-16mp">Мой склад</p>
            </a>
            <div class="account-nav-list-item parrent-item">
                <img src="assets/img/nav-icon4.svg" class="svg" alt="">
                <p class="body-16mp">Баланс</p>
            </div>
            <div class="sub-menu">
                <a href="#" class="sub-menu-item">
                    <p class="body-16mp">Пополнить</p>
                    <div class="sum body-12m">0.00</div>
                </a>
                <div class="sub-menu-item pay-btn">
                    <p class="body-16mp">Отправить в игру</p>
                </div>
            </div>
            <a href="#" class="account-nav-list-item">
                <img src="assets/img/nav-icon6.svg" class="svg" alt="">
                <p class="body-16mp">Биржа персонажей</p>
                <span>NEW</span>
            </a>
            <a href="#" class="account-nav-list-item">
                <img src="assets/img/nav-icon5.svg" class="svg" alt="">
                <p class="body-16mp">Поддержка</p>
            </a>
        </div>
    </div>
    <div class="account-wrap">
        <div class="account-head">
            <div class="menu-account-btn"></div>
            <a href="#">
                <img src="assets/img/web.svg" alt="web">
            </a>
            <a href="#" class="body-14mu lang">RU</a>
            <div class="user">
                <img src="assets/img/avatar.png" alt="web">
            </div>

            <div class="user-modal">
                <div class="user-modal-head">
                    <img src="assets/img/avatar.png" alt="web">
                    <div class="user-modal-head-content">
                        <p class="body-16rp">mymail@mail.com</p>
                        <span class="body-16rp">Пользователь</span>
                    </div>
                </div>
                <div class="user-modal-links">
                    <a href="#" class="user-modal-link body-16rp">
                        <img src="assets/img/setting.svg" alt="">
                        Настройки
                    </a>
                    <a href="#" class="user-modal-link body-16rp">
                        <img src="assets/img/nav-icon4.svg" alt="">
                        Пополнить баланс
                    </a>
                </div>
                <div class="user-modal-btn">
                    <a href="#" class="main-btn body-14mu">Выход</a>
                </div>
            </div>
        </div>
        <div class="account-payment">
            <div class="account-payment__inner">
                <div class="account-payment__inner-left">
                    <p class="h6">Пополнение баланса</p>
                    <div class="account-payment-inputs">
                        <div class="account-payment-inputs__left">
                            <p class="body-16mp">Сумма:</p>
                            <div class="account-payment-inputs__sum">
                                <input type="number" class="account-payment-inputs__input" value="200000" placeholder="200000">
                                <span class="account-payment-inputs__bonus body-12m">+10000 (5%) бонус</span>
                            </div>
                        </div>
                        <div class="account-payment-inputs__right">
                            <p class="body-16mp">Популярный выбор:</p>
                            <div class="account-payment-inputs__actions">
                                <div class="payment-btn-value border-btn body-12bu">100000</div>
                                <div class="payment-btn-value border-btn body-12bu">200000</div>
                                <div class="payment-btn-value border-btn body-12bu">500000</div>
                            </div>
                        </div>
                    </div>
                    <div class="account-payment__info">
                        <div class="account-payment__info-slider">
                            <div class="account-payment-slider" data-min="0" data-step="1" data-max="1000000"></div>
                        </div>
                        <div class="account-payment__info-list">
                            <div class="account-payment__info-list-item body-14mp">
                                <span>RUB</span>
                                <span>7231.43</span>
                            </div>
                            <div class="account-payment__info-list-item body-14mp">
                                <span>USD</span>
                                <span>90.10</span>
                            </div>
                            <div class="account-payment__info-list-item body-14mp">
                                <span>EUR</span>
                                <span>83.79</span>
                            </div>
                            <div class="account-payment__info-list-item body-14mp">
                                <span>BYN</span>
                                <span>305.44</span>
                            </div>
                            <div class="account-payment__info-list-item body-14mp">
                                <span>UAH</span>
                                <span>3732.84</span>
                            </div>
                        </div>
                    </div>
                    <div class="account-payment__box">
                        <p class="body-16mp">Выберите способ оплаты</p>
                        <div class="payments-list payments-list_filter">
                            <label class="payments-list-item" data-filter=".pay1" data-title="Выберите платежную систему">
                                <input type="radio" value="payment1" name="payment">
                                <img src="assets/img/payment1.svg" alt="">
                                <p class="body-12mu">ru</p>
                            </label>
                            <label class="payments-list-item" data-filter=".pay2" data-title="Выберите платежную систему">
                                <input type="radio" value="payment2" name="payment">
                                <img src="assets/img/payment2.svg" alt="">
                                <p class="body-12mu">ua</p>
                            </label>
                            <label class="payments-list-item" data-filter=".pay3" data-title="Выберите платежную систему">
                                <input type="radio" value="payment3" name="payment">
                                <img src="assets/img/payment2.svg" alt="">
                                <p class="body-12mu">international</p>
                            </label>
                            <label class="payments-list-item" data-filter=".pay4" data-title="Выберите платежную систему">
                                <input type="radio" value="payment4" name="payment">
                                <img src="assets/img/payment3.svg" alt="">
                                <p class="body-12mu">crypto</p>
                                <span class="payments-list-item__sale body-12m">+5%</span>
                            </label>
                            <label class="payments-list-item" data-filter=".pay5" data-title="Cвяжитесь с нами">
                                <input type="radio" value="payment5" name="payment">
                                <img src="assets/img/courier.png" alt="">
                                <p class="body-12mu">CS/DOTA SKINS</p>
                                <span class="payments-list-item__sale body-12m">+10%</span>
                            </label>
                            <label class="payments-list-item" data-filter=".pay6" data-title="Cвяжитесь с нами">
                                <input type="radio" value="payment6" name="payment">
                                <img src="assets/img/payment5.svg" alt="">
                                <p class="body-12mu">manual mode</p>
                            </label>
                        </div>
                    </div>
                    <div class="account-payment__box account-payment__box_col">
                        <p class="body-16mp pay-title">Выберите платежную систему</p>
                        <div class="payments-list payments-list_col">
                            <label class="payments-list-item pay1">
                                <input type="radio" value="paypalych" name="pay">
                                <img src="assets/img/payment6.svg" alt="">
                            </label>
                            <label class="payments-list-item pay1">
                                <input type="radio" value="prime" name="pay">
                                <img src="assets/img/payment7.svg" alt="">
                            </label>
                            <label class="payments-list-item pay4">
                                <input type="radio" value="cryptocloud" name="pay">
                                <img src="assets/img/payment8.svg" alt="">
                            </label>
                            <label class="payments-list-item pay2 pay3">
                                <input type="radio" value="unitpay" name="pay">
                                <img src="assets/img/payment9.svg" alt="">
                            </label>
                            <label class="payments-list-item pay5 pay6">
                                <input type="radio" value="telegram" name="pay">
                                <img src="assets/img/payment10.svg" alt="">
                            </label>
                            <label class="payments-list-item pay5 pay6">
                                <input type="radio" value="discord" name="pay">
                                <img src="assets/img/payment11.svg" alt="">
                            </label>
                        </div>
                    </div>
                    <div class="main-btn h8 payment-btn">Оплатить</div>
                    <p class="body-14r">Цена может быть увеличена из-за комиссии платежной системы</p>
                </div>
                <div class="account-payment__inner-right">
                    <p class="h6">Бонусные предметы</p>
                    <p class="body-16mp">Пополняйте баланс и получайте ценные бонусные предметы. Чем больше сумма пополнения, тем лучше награды</p>
                    <div class="account-payment-bonuses">
                        <div class="account-payment-bonuses-item" data-sum="500">
                            <div class="account-payment-bonuses-item__head">
                                <p class="h8">500+ Gold</p>
                                <span></span>
                                <p class="body-16mp">+8% бонус</p>
                            </div>
                            <div class="account-payment-bonuses-item__list">
                                <div class="bonus-item">
                                    <img src="assets/img/bonus1.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Adena x 1,000,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus2.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Ancient Adena x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus3.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Lesser Potion x 50</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus4.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Wooden Arrows x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus5.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Ancient Adena x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus6.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Wooden Arrows x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus7.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Adena x 1,000,000</p>
                                </div>
                            </div>
                        </div>
                        <div class="account-payment-bonuses-item" data-sum="200000">
                            <div class="account-payment-bonuses-item__head">
                                <p class="h8">200000+ Gold</p>
                                <span></span>
                                <p class="body-16mp">+8% бонус</p>
                            </div>
                            <div class="account-payment-bonuses-item__list">
                                <div class="bonus-item">
                                    <img src="assets/img/bonus1.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Adena x 1,000,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus2.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Ancient Adena x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus3.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Lesser Potion x 50</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus4.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Wooden Arrows x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus5.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Ancient Adena x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus6.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Wooden Arrows x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus7.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Adena x 1,000,000</p>
                                </div>
                            </div>
                        </div>
                        <div class="account-payment-bonuses-item" data-sum="1000000">
                            <div class="account-payment-bonuses-item__head">
                                <p class="h8">1000000 Gold</p>
                                <span></span>
                                <p class="body-16mp">+8% бонус</p>
                            </div>
                            <div class="account-payment-bonuses-item__list">
                                <div class="bonus-item">
                                    <img src="assets/img/bonus1.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Adena x 1,000,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus2.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Ancient Adena x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus3.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Lesser Potion x 50</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus4.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Wooden Arrows x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus5.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Ancient Adena x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus6.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Wooden Arrows x 1,000</p>
                                </div>
                                <div class="bonus-item">
                                    <img src="assets/img/bonus7.png" alt="" class="bonus-item__img">
                                    <p class="body-14rp">Adena x 1,000,000</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <span class="body-16rp">© 2024 BAZA, Powered by L2CMS</span>
    </div>
</section>

<div style="display: none;">
    <div class="box-modal form-modal" id="paymentSucModal">
        <form action="#" class="form-wrap">
            <div class="arcticmodal-close form-wrap-close">
                <img src="assets/img/close.svg" alt="svg" class="svg">
            </div>
            <div class="suc-icon">
                <img src="assets/img/check.svg" alt="">
            </div>
            <p class="h5" style="margin-bottom: 0;">Баланс пополнен</p>
            <div class="arcticmodal-close main-btn body-14mu">Закрыть</div>
        </form>
        <div class="modal-overlay arcticmodal-close"></div>
    </div>
</div>

<div style="display: none;">
    <div class="box-modal form-modal" id="payModal">
        <form action="#" class="form-wrap">
            <div class="arcticmodal-close form-wrap-close">
                <img src="assets/img/close.svg" alt="svg" class="svg">
            </div>
            <p class="h5">Перевести баланс в игру</p>
            <label>
                <span class="body-12bu">Персонаж</span>
                <div class="custom-select">
                    <select class="form-input">
                        <option value="" disabled selected>Выберите персонажа</option>
                        <option value="1">Персонаж 1</option>
                        <option value="2">Персонаж 2</option>
                    </select>
                </div>
            </label>
            <label>
                <span class="body-12bu">Сумма</span>
                <div class="number-wrap">
                    <input type="number" class="form-input" min="0" max="100000000" value="0"  placeholder="0">
                    <div class="plus"></div>
                    <div class="minus"></div>
                </div>
            </label>
            <input type="submit" value="подтвердить" class="main-btn body-14mu">
        </form>
        <div class="modal-overlay arcticmodal-close"></div>
    </div>
</div>


<?php include 'footer.php'; ?>