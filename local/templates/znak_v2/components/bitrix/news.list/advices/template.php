<?php 
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$this->setFrameMode(true);
?>

<div class="slider-wrapper">
    <div id="advice-slider" class="swiper">
        <div class="swiper-wrapper">
            <? foreach($arResult["ITEMS"] as $arItem): ?>
                <!--Advice card start -->
                <a class="swiper-slide advice-card" href="<?=$arItem["DETAIL_PAGE_URL"]?>" >
                    <div class="advice-card-image-wrapper">
                        <? $image = CFile::ResizeImageGet(
                            $arItem["PREVIEW_PICTURE"]["ID"],
                            ['width' => 320, 'height' => 175],
                            BX_RESIZE_IMAGE_EXACT,
                            true,
                            ['quality' => 80],
                            false,
                            80
                        ); 
        
                        if(empty($image['src'])){
                             $image['src'] = SITE_TEMPLATE_PATH."/assets/image/no-image.jpg";
                        }

                        ?>
                        <img src="<?= $image['src'] ?>" alt="Совет[<?=$arItem["NAME"]?>]">
                        <div class="image-shadow"></div>
                        <div class="advice-card-overlay" >

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path d="M12.0003 3C17.3924 3 21.8784 6.87976 22.8189 12C21.8784 17.1202 17.3924 21 12.0003 
                                21C6.60812 21 2.12215 17.1202 1.18164 12C2.12215 6.87976 6.60812 3 12.0003 3ZM12.0003 
                                19C16.2359 19 19.8603 16.052 20.7777 12C19.8603 7.94803 16.2359 5 12.0003 5C7.7646 5 
                                4.14022 7.94803 3.22278 12C4.14022 16.052 7.7646 19 12.0003 19ZM12.0003 16.5C9.51498 
                                16.5 7.50026 14.4853 7.50026 12C7.50026 9.51472 9.51498 7.5 12.0003 7.5C14.4855 7.5 
                                16.5003 9.51472 16.5003 12C16.5003 14.4853 14.4855 16.5 12.0003 16.5ZM12.0003 14.5C13.381
                                    14.5 14.5003 13.3807 14.5003 12C14.5003 10.6193 13.381 9.5 12.0003 9.5C10.6196 9.5 9.50026
                                    10.6193 9.50026 12C9.50026 13.3807 10.6196 14.5 12.0003 14.5Z">
                                </path>
                            </svg>
                            <span>Подробнее</span>
                        </div>
                    </div>
                    <div class="advice-card-content">
                        <h1><?=$arItem["NAME"]?></h1>
                    </div>
                </a>
                <!--Advice card end -->
            <? endforeach; ?>

            <div class="swiper-slide advice-slider-more">
                <a href="/recommends/" class="advice-more-btn">
                    <span class="advice-more-btn-circle">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"></path>
                            <path d="M13 6l6 6-6 6"></path>
                        </svg>
                    </span>
                    <span class="advice-more-btn-text">Смотреть больше советов</span>
                </a>
            </div>

        </div>
    </div>
</div>
