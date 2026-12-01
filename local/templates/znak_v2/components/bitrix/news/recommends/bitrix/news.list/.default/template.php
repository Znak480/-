<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>

<div class="recommends-list">
	<div class="container">
		<div class="recommends-list-content">
			<?php foreach($arResult["ITEMS"] as $arItem):?>
				<?php 
					$titleTag ="h3";
					$imageTag = "div";
					$href = "";
					
					if(!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])){
						$titleTag = "a";
						$imageTag = "a";
						$href = 'href=' .'"' .  $arItem['DETAIL_PAGE_URL']  .'"';
					}
				?>
				<article class="recommends-item">
					<<?= $imageTag ?> <?= $href ?> class="recommends-item-image">
						<img
							src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>"
							width="<?=$arItem["PREVIEW_PICTURE"]["WIDTH"]?>"
							height="<?=$arItem["PREVIEW_PICTURE"]["HEIGHT"]?>"
							alt="<?=$arItem["PREVIEW_PICTURE"]["ALT"]?>"
							title="<?=$arItem["PREVIEW_PICTURE"]["TITLE"]?>"
						>
					</<?= $imageTag ?>>
					<div class="recommends-item-body">
						<?if($arParams["DISPLAY_NAME"]!="N" && $arItem["NAME"]):?>
							<<?= $titleTag ?> <?= $href ?> class="recommends-item-title"><?= $arItem["NAME"]?></<?= $titleTag ?>>
						<?endif;?>

						<?if($arParams["DISPLAY_PREVIEW_TEXT"]!="N" && $arItem["PREVIEW_TEXT"]):?>
							<div class="recommends-item-preview">
								<div class="recommends-item-preview-inner">
									<?= $arItem["PREVIEW_TEXT"]; ?>
								</div>
							</div>
						<?endif;?>
					</div>
				</article>
			<?php endforeach ?>
		</div>
		<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
			<?=$arResult["NAV_STRING"]?>
		<?endif;?>				
	</div>
</div>
