<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php") ?>

<div data-entity="overlock" no-title>
    <? $APPLICATION->IncludeComponent(
      "bitrix:breadcrumb", 
      "znak", 
      array(
          "COMPONENT_TEMPLATE" => ".default",
          "START_FROM" => "0",
          "PATH" => "",
          "SITE_ID" => "-",
      ),
      false
    );?>
   
    <section class="section">
        <!-- VANDA AND VISION -->
        <div class="container resizeble-container">
            <div class="overlock-hero">
                <div class="overlock-hero-content">
                    <h1 class="overlock-hero-title">Оверлок</h1>
                    <p class="overlock-hero-description">
                        Это профессиональная обработка краёв покрытия, которая придаёт изделию аккуратный и завершённый внешний вид
                    </p>
                </div>
                <div class="overlock-hero-image-wrapper">
                    <img class="overlock-hero-image" src="<?= SITE_TEMPLATE_PATH ."/assets/image/overlock-hero.jpg" ?>" alt="Изображение Оверлок">
                </div>
            </div>
        </div>


        <div class="container">        
            <ul class="advantages-list">
                <li class="advantages-item">
                    <span class="advantages-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                            <path d="M0 0h16v16H0z" fill="none" />
                            <path fill="#244082" d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638l-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89l-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622l-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01l.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637l.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89l.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622l.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                        </svg>
                    </span>
                    <span class="advantages-text">Аккуратный и законченный внешний вид изделия</span>
                </li>
                <li class="advantages-item">
                    <span class="advantages-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                            <path d="M0 0h16v16H0z" fill="none" />
                            <path fill="#244082" d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638l-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89l-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622l-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01l.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637l.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89l.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622l.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                        </svg>
                    </span>
                    <span class="advantages-text">Защита краёв от износа и распускания</span>
                </li>
                <li class="advantages-item">
                    <span class="advantages-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                            <path d="M0 0h16v16H0z" fill="none" />
                            <path fill="#244082" d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638l-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89l-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622l-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01l.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637l.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89l.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622l.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                        </svg>
                    </span>
                    <span class="advantages-text">Продление срока службы ковролина</span>
                </li>
                <li class="advantages-item">
                    <span class="advantages-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                            <path d="M0 0h16v16H0z" fill="none" />
                            <path fill="#244082" d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638l-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89l-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622l-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01l.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637l.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89l.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622l.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                        </svg>
                    </span>
                    <span class="advantages-text">Возможность изготовления ковра по индивидуальным размерам</span>
                </li>
                <li class="advantages-item">
                    <span class="advantages-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                            <path d="M0 0h16v16H0z" fill="none" />
                            <path fill="#244082" d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638l-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89l-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622l-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01l.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637l.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89l.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622l.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                        </svg>
                    </span>
                    <span class="advantages-text">Подходит для дома, офиса и коммерческих помещений</span>
                </li>
                <li class="advantages-item">
                    <span class="advantages-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16">
                            <path d="M0 0h16v16H0z" fill="none" />
                            <path fill="#244082" d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638l-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89l-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622l-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01l.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637l.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89l.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622l.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708" />
                        </svg>
                    </span>
                    <span class="advantages-text">Качественная обработка на профессиональном оборудовании</span>
                </li>
            </ul>
            

            <div class="section-prices">
                <h2 class="section-prices-title">Стоимость услуг</h2>
                <div class="section-prices-content">
                    <div class="price-card">
                        <div class="price-row">
                            <span class="name">Ковровое покрытие <br> приобретено в ЗНАКе</span>
                            <span class="line"></span>
                            <span class="price">100,00 руб./пог. м.</span>
                        </div>
                    </div>
                    <div class="price-card">
                        <div class="price-row">
                            <span class="name">Ковровое покрытие <br> клиента</span>
                            <span class="line"></span>
                            <span class="price">150,00 руб./пог. м.</span>
                        </div>
                    </div>

                    <p class="price-info">
                        Заказ на распил ЛДСП Вы можете оформить у менеджера по заказам.<br>
                        ТЦ "Красный Знак", 1 этаж.
                    </p>
                </div>
            </div>

        </div>
    </section>
</div>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php") ?>