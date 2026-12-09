<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true){
    die();
}

$id         = $arParams["SLIDER_ID"] ?? "banner";
$sliderType = $arParams["SLIDER_TYPE"] ?? "adaptive";   
$isFancybox = ($arParams["USE_FANCYBOX"] ?? "N") === "Y";

$fancyboxAttr = $isFancybox ? ' data-fancybox="' . htmlspecialcharsbx($id) . '"' : '';
?>

<div id="<?= $id ?>" class="swiper">
    <div class="swiper-wrapper">
        <?php foreach ($arResult["ITEMS"] as $item): ?>
            <?php 
                $mobile = CFile::ResizeImageGet(
                    $item["PROPERTIES"]["IMAGE_MOBILE"]["VALUE"],
                    ['width' => 528, 'height' => 660],
                    BX_RESIZE_IMAGE_EXACT,
                    true,
                );
                
                $tablet = CFile::ResizeImageGet(
                    $item["PROPERTIES"]["IMAGE_TABLET"]["VALUE"],
                    ['width' => 660, 'height' => 264],
                    BX_RESIZE_IMAGE_EXACT,
                    true,
                );
                
                $desktop = CFile::ResizeImageGet(
                    $item["PREVIEW_PICTURE"]["ID"],
                    ['width' => 1180, 'height' => 264],
                    BX_RESIZE_IMAGE_EXACT,
                    true,
                );
                
                if (empty($desktop['src'])) {
                    $desktop['src'] = $item["PREVIEW_PICTURE"]["SRC"];
                }

                $href = ($isFancybox ? $item["PREVIEW_PICTURE"]["SRC"] : $item["PROPERTIES"]["LINK"]["VALUE"]) ?: 'javascript:void(0)';
            ?>
            <a 
                href="<?= htmlspecialcharsbx($href) ?>" 
                class="swiper-slide banner-swiper"
                <?= $fancyboxAttr ?>
            >
                <?php if ($sliderType === "adaptive"): ?>
                    <picture>
                                        
                        <?php if (!empty($mobile['src'])): ?>
                            <source media="(max-width: 767px)" srcset="<?= $mobile['src'] ?>">
                        <?php endif; ?>
                        
                        <?php if (!empty($tablet['src'])): ?>
                            <source media="(max-width: 989px)" srcset="<?= $tablet['src'] ?>">
                        <?php endif; ?>
                        
                        <img 
                            src="<?= $desktop['src'] ?>" 
                            alt="Баннер-<?= htmlspecialcharsbx($item['NAME']) ?>"
                            loading="lazy"
                            width="1180"
                            height="264"
                        >
                    </picture>
                <?php else: ?>
                    <img src="<?= $item["PREVIEW_PICTURE"]["SRC"] ?>"
                         alt="Баннер-<?= htmlspecialcharsbx($item['NAME']) ?>"
                         loading="lazy" 
                         class="banner-swiper-img"
                    >
                <?php endif;?>
            </a>    
        <?php endforeach; ?>
    </div>
   
</div>