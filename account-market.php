<!doctype html>
<html lang="eu">
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="format-detection" content="telephone=no">
	<link rel="profile" href="https://gmpg.org/xfn/11">
    <title>Market</title>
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
            <a href="#" class="account-nav-list-item active">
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
        <div class="tabs">
          <div class="tabs__nav">
            <div class="tabs__nav-item active primary-btn body-14mu">Пополнить</div>
            <div class="tabs__nav-item primary-btn body-14mu">Вывести</div>
          </div>
          <div class="tabs__content">
            <div class="tabs__item active">
              <div class="account-payment">
                <div class="account-payment__inner">
                    <div class="account-payment__inner-left">
                        <p class="h6">Пополнение баланса</p>
                        <div class="account-payment-inputs">
                            <div class="account-payment-inputs__left">
                                <p class="body-16mp">Сумма:</p>
                                <div class="account-payment-inputs__sum">
                                    <input type="number" class="account-payment-inputs__input" value="200000" placeholder="200000">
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
                    <div class="account-payment__inner-right account-payment__inner-right_auto">
                        <p class="h6">перевод биржевого баланса на аккаунт</p>
                        <form action="" class="form-wrap">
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
                            <div class="count-input">
                              <div class="number-wrap">
                                  <input type="number" class="form-input" min="0" max="120100" value="0"  placeholder="0">
                                  <div class="plus"></div>
                                  <div class="minus"></div>
                              </div>
                              <div class="count-all primary-btn body-12mu" data-all-counts="120100">Все 120100</div>
                          </div>
                        </label>
                        <input type="submit" value="отправить" class="primary-btn primary-btn_border h8">
                        <div class="account-payment-warning">
                          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.713 16.713C12.9043 16.521 13 16.2833 13 16V12C13 11.7167 12.904 11.4793 12.712 11.288C12.52 11.0967 12.2827 11.0007 12 11C11.7173 10.9993 11.48 11.0953 11.288 11.288C11.096 11.4807 11 11.718 11 12V16C11 16.2833 11.096 16.521 11.288 16.713C11.48 16.905 11.7173 17.0007 12 17C12.2827 16.9993 12.5203 16.9043 12.713 16.713ZM12.713 8.712C12.9043 8.52067 13 8.28333 13 8C13 7.71667 12.904 7.47933 12.712 7.288C12.52 7.09667 12.2827 7.00067 12 7C11.7173 6.99933 11.48 7.09533 11.288 7.288C11.096 7.48067 11 7.718 11 8C11 8.282 11.096 8.51967 11.288 8.713C11.48 8.90633 11.7173 9.002 12 9C12.2827 8.998 12.5203 8.902 12.713 8.712ZM12 22C10.6167 22 9.31667 21.7373 8.1 21.212C6.88334 20.6867 5.825 19.9743 4.925 19.075C4.025 18.1757 3.31267 17.1173 2.788 15.9C2.26333 14.6827 2.00067 13.3827 2 12C1.99933 10.6173 2.262 9.31733 2.788 8.1C3.314 6.88267 4.02633 5.82433 4.925 4.925C5.82367 4.02567 6.882 3.31333 8.1 2.788C9.318 2.26267 10.618 2 12 2C13.382 2 14.682 2.26267 15.9 2.788C17.118 3.31333 18.1763 4.02567 19.075 4.925C19.9737 5.82433 20.6863 6.88267 21.213 8.1C21.7397 9.31733 22.002 10.6173 22 12C21.998 13.3827 21.7353 14.6827 21.212 15.9C20.6887 17.1173 19.9763 18.1757 19.075 19.075C18.1737 19.9743 17.1153 20.687 15.9 21.213C14.6847 21.739 13.3847 22.0013 12 22ZM12 20C14.2333 20 16.125 19.225 17.675 17.675C19.225 16.125 20 14.2333 20 12C20 9.76667 19.225 7.875 17.675 6.325C16.125 4.775 14.2333 4 12 4C9.76667 4 7.875 4.775 6.325 6.325C4.775 7.875 4 9.76667 4 12C4 14.2333 4.775 16.125 6.325 17.675C7.875 19.225 9.76667 20 12 20Z" fill="#CCCCCC"/>
                          </svg>
                          <p class="body-14mp">Перевод биржевого баланса возможен только на аккаунт, на котором есть персонаж, созданный в течение последнего часа.</p>
                        </div>
                      </form>
                    </div>
                </div>
              </div>
            </div>
            <div class="tabs__item">
              <div class="account-payment">
                <div class="account-payment__inner">
                  <div class="account-payment__inner-left">
                    <p class="h6">
                      <span class="account-payment__title-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <g clip-path="url(#clip0_3029_3688)">
                          <path d="M19.29 4.75L16.9 1.5225C16.5631 1.05205 16.1189 0.668582 15.6044 0.403832C15.0898 0.139082 14.5196 0.000654771 13.9409 1.72328e-06H6.05921C5.48505 -0.000557747 4.91896 0.135116 4.40744 0.395876C3.89591 0.656636 3.45355 1.03504 3.11671 1.5L0.666708 4.7675C0.213581 5.4038 -0.0216718 6.16955 -0.00395021 6.9505C0.0137714 7.73146 0.283518 8.48575 0.765042 9.10084L7.77421 18.925C8.03952 19.2611 8.37775 19.5326 8.76335 19.7188C9.14895 19.905 9.57183 20.0012 10 20C10.4382 19.9989 10.8703 19.8968 11.2627 19.7017C11.655 19.5066 11.9972 19.2237 12.2625 18.875L19.1792 9.20084C19.6881 8.57602 19.9751 7.79992 19.9951 6.99436C20.0152 6.18879 19.7672 5.39937 19.29 4.75ZM2.68921 6.23917L5.13421 2.97584C5.23954 2.82878 5.37837 2.70892 5.53923 2.62617C5.70008 2.54343 5.87832 2.50018 6.05921 2.5H8.05171L6.81838 6.81834L6.88921 7.08334H13.1109L13.1817 6.81834L11.9484 2.5H13.9409C14.1252 2.50113 14.3066 2.54653 14.4698 2.63238C14.6329 2.71823 14.7731 2.84203 14.8784 2.99334L17.2775 6.235C17.3641 6.35654 17.425 6.49444 17.4566 6.64029C17.4881 6.78615 17.4895 6.93689 17.4609 7.08334H13.1109L10.4275 17.1458L10.2667 17.3717C10.2351 17.4122 10.1947 17.4448 10.1484 17.4671C10.1021 17.4893 10.0514 17.5006 10 17.5C9.9167 17.5042 9.83494 17.4761 9.77171 17.4217L9.57088 17.1408L6.88921 7.08334H2.53421C2.50147 6.93947 2.49833 6.79045 2.52498 6.64533C2.55163 6.50021 2.6075 6.36202 2.68921 6.23917Z" fill="#CCCCCC"/>
                          </g>
                          <defs>
                          <clipPath id="clip0_3029_3688">
                          <rect width="20" height="20" fill="white"/>
                          </clipPath>
                          </defs>
                        </svg>
                      </span>
                      баланс: 2000000
                    </p>
                    <form action="#" class="form-wrap">
                      <label>
                        <span class="body-16mp">Способ вывода:</span>
                        <div class="custom-select">
                            <select class="form-input">
                                <option value="" disabled>Выберите способ</option>
                                <option value="1">На мастер-аккаунт</option>
                                <option value="2" selected>TRC20</option>
                                <option value="3" data-block="#show1">СБП</option>
                            </select>
                        </div>
                      </label>
                      <div id="show1" class="show-block">
                        <label>
                          <span class="body-16mp">Название банка:</span>
                          <input type="text" class="form-input" placeholder="Введите название банка">
                        </label>
                      </div>
                      <label>
                        <span class="body-16mp">Адрес кошелька:</span>
                        <input type="text" class="form-input" placeholder="Введите адрес кошелька">
                      </label>
                      <label>
                        <span class="body-16mp">Сумма вывода:</span>
                        <div class="count-input">
                          <div class="number-wrap">
                              <input type="number" class="form-input" min="0" max="10000000" value="200000" placeholder="0">
                          </div>
                          <div class="count-all primary-btn primary-btn_border body-12mu" data-all-counts="200000">вывести все</div>
                        </div>
                      </label>
                      <label>
                        <span class="body-16mp">Введите PIN-код:</span>
                        <div class="count-input">
                          <div class="number-wrap">
                              <input type="text" class="form-input" placeholder="_______________">
                          </div>
                          <div class="primary-btn primary-btn_border body-12mu">получить PIN</div>
                        </div>
                        <span class="body-14m">PIN-код будет отправлен на ваш email и действителен ограниченное время.</span>
                      </label>
                      <div class="account-payment-warning">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M12.713 16.713C12.9043 16.521 13 16.2833 13 16V12C13 11.7167 12.904 11.4793 12.712 11.288C12.52 11.0967 12.2827 11.0007 12 11C11.7173 10.9993 11.48 11.0953 11.288 11.288C11.096 11.4807 11 11.718 11 12V16C11 16.2833 11.096 16.521 11.288 16.713C11.48 16.905 11.7173 17.0007 12 17C12.2827 16.9993 12.5203 16.9043 12.713 16.713ZM12.713 8.712C12.9043 8.52067 13 8.28333 13 8C13 7.71667 12.904 7.47933 12.712 7.288C12.52 7.09667 12.2827 7.00067 12 7C11.7173 6.99933 11.48 7.09533 11.288 7.288C11.096 7.48067 11 7.718 11 8C11 8.282 11.096 8.51967 11.288 8.713C11.48 8.90633 11.7173 9.002 12 9C12.2827 8.998 12.5203 8.902 12.713 8.712ZM12 22C10.6167 22 9.31667 21.7373 8.1 21.212C6.88334 20.6867 5.825 19.9743 4.925 19.075C4.025 18.1757 3.31267 17.1173 2.788 15.9C2.26333 14.6827 2.00067 13.3827 2 12C1.99933 10.6173 2.262 9.31733 2.788 8.1C3.314 6.88267 4.02633 5.82433 4.925 4.925C5.82367 4.02567 6.882 3.31333 8.1 2.788C9.318 2.26267 10.618 2 12 2C13.382 2 14.682 2.26267 15.9 2.788C17.118 3.31333 18.1763 4.02567 19.075 4.925C19.9737 5.82433 20.6863 6.88267 21.213 8.1C21.7397 9.31733 22.002 10.6173 22 12C21.998 13.3827 21.7353 14.6827 21.212 15.9C20.6887 17.1173 19.9763 18.1757 19.075 19.075C18.1737 19.9743 17.1153 20.687 15.9 21.213C14.6847 21.739 13.3847 22.0013 12 22ZM12 20C14.2333 20 16.125 19.225 17.675 17.675C19.225 16.125 20 14.2333 20 12C20 9.76667 19.225 7.875 17.675 6.325C16.125 4.775 14.2333 4 12 4C9.76667 4 7.875 4.775 6.325 6.325C4.775 7.875 4 9.76667 4 12C4 14.2333 4.775 16.125 6.325 17.675C7.875 19.225 9.76667 20 12 20Z" fill="#CCCCCC"/>
                        </svg>
                        <p class="body-14mp">Заявки на вывод средств обрабатываются еженедельно (по Вторникам до 06:00 (GMT +3), все выводы, которые будут оформлены позднее указанного времени, пойдут в список на следующую неделю), после чего они передаются в платежную систему, что может занять дополнительные 24-72 часа. Перевод средств на ваш денежный счет осуществляется в течение 14 дней.</p>
                      </div>
                      <input type="submit" value="создать заявку" class="main-btn h8">
                    </form>
                  </div>
                  <div class="account-payment__inner-right">
                      <p class="h6">история вывода</p>
                      <div class="account-payment-table">
                        <div class="account-payment-table__inner">
                          
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">ID</div>
                            <div class="account-payment-table__item">Дата</div>
                            <div class="account-payment-table__item">платежная система</div>
                            <div class="account-payment-table__item">к списанию</div>
                            <div class="account-payment-table__item">комиссия (25%)</div>
                            <div class="account-payment-table__item">статус</div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">CryptoCloud</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.52036 17.1064C9.12296 17.1066 8.74183 16.9486 8.46106 16.6674L5.25845 13.4659C4.91385 13.1212 4.91385 12.5624 5.25845 12.2177C5.60317 11.8731 6.16194 11.8731 6.50666 12.2177L9.52036 15.2314L17.4933 7.25845C17.8381 6.91385 18.3968 6.91385 18.7415 7.25845C19.0862 7.60317 19.0862 8.16194 18.7415 8.50666L10.5797 16.6674C10.2989 16.9486 9.91776 17.1066 9.52036 17.1064Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Paypalich</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4693 8.53C11.61 8.67045 11.8006 8.74934 11.9993 8.74934C12.1981 8.74934 12.3887 8.67045 12.5293 8.53L13.5293 7.53C13.6341 7.42511 13.7054 7.29154 13.7343 7.14614C13.7632 7.00074 13.7483 6.85004 13.6916 6.71308C13.6349 6.57611 13.5389 6.45903 13.4157 6.37661C13.2925 6.29419 13.1476 6.25013 12.9993 6.25H10.9993C10.8511 6.25013 10.7062 6.29419 10.583 6.37661C10.4598 6.45903 10.3638 6.57611 10.3071 6.71308C10.2503 6.85004 10.2355 7.00074 10.2644 7.14614C10.2933 7.29154 10.3646 7.42511 10.4693 7.53L11.4693 8.53ZM11.4693 15.47C11.61 15.3295 11.8006 15.2507 11.9993 15.2507C12.1981 15.2507 12.3887 15.3295 12.5293 15.47L13.5293 16.47C13.6341 16.5749 13.7054 16.7085 13.7343 16.8539C13.7632 16.9993 13.7483 17.15 13.6916 17.2869C13.6349 17.4239 13.5389 17.541 13.4157 17.6234C13.2925 17.7058 13.1476 17.7499 12.9993 17.75H10.9993C10.8511 17.7499 10.7062 17.7058 10.583 17.6234C10.4598 17.541 10.3638 17.4239 10.3071 17.2869C10.2503 17.15 10.2355 16.9993 10.2644 16.8539C10.2933 16.7085 10.3646 16.5749 10.4693 16.47L11.4693 15.47Z" fill="white"/>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1491 12.0002L13.3361 11.8392C15.3111 10.1368 16.9535 8.08313 18.1801 5.78217C18.291 5.57395 18.3486 5.34149 18.3478 5.10557C18.347 4.86964 18.2877 4.6376 18.1753 4.43018C18.0628 4.22276 17.9008 4.04643 17.7035 3.91695C17.5063 3.78746 17.2801 3.70886 17.0451 3.68817L15.8711 3.58617C13.2953 3.36125 10.7048 3.36125 8.12908 3.58617L6.95508 3.68817C6.72006 3.70886 6.49383 3.78746 6.29661 3.91695C6.09939 4.04643 5.93733 4.22276 5.8249 4.43018C5.71248 4.6376 5.65319 4.86964 5.65235 5.10557C5.65151 5.34149 5.70914 5.57395 5.82008 5.78217C7.04663 8.08313 8.68903 10.1368 10.6641 11.8392L10.8511 12.0002L10.6641 12.1612C8.68884 13.8641 7.04642 15.9185 5.82008 18.2202C5.70936 18.4283 5.65191 18.6607 5.65286 18.8965C5.65382 19.1323 5.71314 19.3642 5.82555 19.5714C5.93795 19.7787 6.09993 19.9549 6.29703 20.0844C6.49412 20.2138 6.7202 20.2924 6.95508 20.3132L8.12908 20.4152C10.7051 20.6412 13.2951 20.6412 15.8711 20.4152L17.0451 20.3132C17.28 20.2924 17.506 20.2138 17.7031 20.0844C17.9002 19.9549 18.0622 19.7787 18.1746 19.5714C18.287 19.3642 18.3463 19.1323 18.3473 18.8965C18.3483 18.6607 18.2908 18.4283 18.1801 18.2202C16.9536 15.9188 15.3112 13.8648 13.3361 12.1622L13.1491 12.0002ZM12.0041 11.0062L12.0061 11.0042L12.3571 10.7022C14.1634 9.14506 15.6705 7.27137 16.8041 5.17317L15.7401 5.08017C13.2515 4.86289 10.7487 4.86289 8.26008 5.08017L7.19508 5.17317C8.32889 7.27181 9.83626 9.14585 11.6431 10.7032L11.9931 11.0052L11.9961 11.0062H12.0041ZM12.0061 12.9962L12.0041 12.9942H11.9961L11.9931 12.9962L11.6431 13.2982C9.83626 14.8555 8.32889 16.7295 7.19508 18.8282L8.25908 18.9202C10.7491 19.1382 13.2521 19.1382 15.7401 18.9202L16.8041 18.8272C15.6706 16.7286 14.1635 14.8546 12.3571 13.2972L12.0061 12.9962Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                          <div class="account-payment-table__row">
                            <div class="account-payment-table__item">24353</div>
                            <div class="account-payment-table__item">13/02/26, 16:33</div>
                            <div class="account-payment-table__item">Unitpay</div>
                            <div class="account-payment-table__item">84000.00</div>
                            <div class="account-payment-table__item">4000.00</div>
                            <div class="account-payment-table__item">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9998 5.99982C17.8123 5.81235 17.558 5.70703 17.2928 5.70703C17.0277 5.70703 16.7733 5.81235 16.5858 5.99982L11.9998 10.5858L7.41382 5.99982C7.22629 5.81235 6.97198 5.70703 6.70682 5.70703C6.44165 5.70703 6.18735 5.81235 5.99982 5.99982C5.81235 6.18735 5.70703 6.44165 5.70703 6.70682C5.70703 6.97198 5.81235 7.22629 5.99982 7.41382L10.5858 11.9998L5.99982 16.5858C5.81235 16.7733 5.70703 17.0277 5.70703 17.2928C5.70703 17.558 5.81235 17.8123 5.99982 17.9998C6.18735 18.1873 6.44165 18.2926 6.70682 18.2926C6.97198 18.2926 7.22629 18.1873 7.41382 17.9998L11.9998 13.4138L16.5858 17.9998C16.7733 18.1873 17.0277 18.2926 17.2928 18.2926C17.558 18.2926 17.8123 18.1873 17.9998 17.9998C18.1873 17.8123 18.2926 17.558 18.2926 17.2928C18.2926 17.0277 18.1873 16.7733 17.9998 16.5858L13.4138 11.9998L17.9998 7.41382C18.1873 7.22629 18.2926 6.97198 18.2926 6.70682C18.2926 6.44165 18.1873 6.18735 17.9998 5.99982Z" fill="white"/>
                              </svg>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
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