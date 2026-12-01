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

<div class="recommend">
	<div class="container">

		<div class="recommend-content">
			<?if($arParams["DISPLAY_DATE"]!="N" && $arResult["DISPLAY_ACTIVE_FROM"]):?>
				<span class="news-date-time recommend-date"><?=$arResult["DISPLAY_ACTIVE_FROM"]?></span>
			<?endif;?>
			<?if($arParams["DISPLAY_PICTURE"]!="N" && is_array($arResult["DETAIL_PICTURE"])):?>
				<div class="recommend-picture">
					<img
						class="detail_picture recommend-img"
						border="0"
						src="<?=$arResult["DETAIL_PICTURE"]["SRC"]?>"
						width="<?=$arResult["DETAIL_PICTURE"]["WIDTH"]?>"
						height="<?=$arResult["DETAIL_PICTURE"]["HEIGHT"]?>"
						alt="<?=$arResult["DETAIL_PICTURE"]["ALT"]?>"
						title="<?=$arResult["DETAIL_PICTURE"]["TITLE"]?>"
					/>
				</div>
			<?endif?>

			

			<?if($arParams["DISPLAY_PREVIEW_TEXT"]!="N" && ($arResult["FIELDS"]["PREVIEW_TEXT"] ?? '')):?>
				<p class="recommend-preview"><?=$arResult["FIELDS"]["PREVIEW_TEXT"]; unset($arResult["FIELDS"]["PREVIEW_TEXT"]);?></p>
			<?endif;?>

			<?if($arResult["NAV_RESULT"]):?>
				<div class="recommend-pager recommend-pager-top">
					<?if($arParams["DISPLAY_TOP_PAGER"]):?><?=$arResult["NAV_STRING"]?><br /><?endif;?>
				</div>
				<div class="recommend-nav-text"><?echo $arResult["NAV_TEXT"];?></div>
				<div class="recommend-pager recommend-pager-bottom">
					<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?><br /><?=$arResult["NAV_STRING"]?><?endif;?>
				</div>
			<?elseif($arResult["DETAIL_TEXT"] <> ''):?>
				<div class="recommend-text"><?echo $arResult["DETAIL_TEXT"];?></div>
			<?else:?>
				<div class="recommend-text recommend-text-preview"><?echo $arResult["PREVIEW_TEXT"];?></div>
			<?endif?>

			<div class="recommend-clear" style="clear:both"></div>
			<br />

			<?if(!empty($arResult["FIELDS"])):?>
				<div class="recommend-fields">
					<?foreach($arResult["FIELDS"] as $code=>$value):
						if ('PREVIEW_PICTURE' == $code || 'DETAIL_PICTURE' == $code)
						{
							?><div class="recommend-field recommend-field-<?=strtolower($code)?>">
								<span class="recommend-field-name"><?=GetMessage("IBLOCK_FIELD_".$code)?>:</span>&nbsp;<?
							if (!empty($value) && is_array($value))
							{
								?><img class="recommend-field-img" border="0" src="<?=$value["SRC"]?>" width="<?=$value["WIDTH"]?>" height="<?=$value["HEIGHT"]?>"><?
							}
							?></div><?
						}
						else
						{
							?><div class="recommend-field recommend-field-<?=strtolower($code)?>">
								<span class="recommend-field-name"><?=GetMessage("IBLOCK_FIELD_".$code)?>:</span>&nbsp;<span class="recommend-field-value"><?=$value;?></span>
							</div><?
						}
						?><br />
					<?endforeach;?>
				</div>
			<?endif;?>

			<?if(!empty($arResult["DISPLAY_PROPERTIES"])):?>
				<div class="recommend-props">
					<?foreach($arResult["DISPLAY_PROPERTIES"] as $pid=>$arProperty):?>
						<div class="recommend-prop recommend-prop-<?=strtolower($pid)?>">
							<span class="recommend-prop-name"><?=$arProperty["NAME"]?>:</span>&nbsp;
							<span class="recommend-prop-value">
								<?if(is_array($arProperty["DISPLAY_VALUE"])):?>
									<?=implode("&nbsp;/&nbsp;", $arProperty["DISPLAY_VALUE"]);?>
								<?else:?>
									<?=$arProperty["DISPLAY_VALUE"];?>
								<?endif?>
							</span>
						</div>
						<br />
					<?endforeach;?>
				</div>
			<?endif;?>

			<?if(array_key_exists("USE_SHARE", $arParams) && $arParams["USE_SHARE"] == "Y"):?>
				<div class="news-detail-share recommend-share">
					<noindex>
					<?
					$APPLICATION->IncludeComponent("bitrix:main.share", "", array(
							"HANDLERS" => $arParams["SHARE_HANDLERS"],
							"PAGE_URL" => $arResult["~DETAIL_PAGE_URL"],
							"PAGE_TITLE" => $arResult["~NAME"],
							"SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
							"SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
							"HIDE" => $arParams["SHARE_HIDE"],
						),
						$component,
						array("HIDE_ICONS" => "Y")
					);
					?>
					</noindex>
				</div>
			<?endif;?>

		</div>

	</div>
</div>