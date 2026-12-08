<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true){ die(); }

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */

$this->setFrameMode(true);

global $arrFilter;
$currentCity = $arParams['CURRENT_CITY'];

$arrFilter = array(
    array(
        "LOGIC" => "OR",
        array("PROPERTY_RAITING_PRODAZH_VALUE" => "Акция"),
        array("!=PROPERTY_AKTSIYA_" => false),
		array("!PROPERTY_AKTSIYA_" => array())
    ),
);
?>

<div data-page="stocks-list">
    <?php $APPLICATION->IncludeComponent(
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
		<div class="container resizeble-container">
			<?$APPLICATION->IncludeComponent(
				"bitrix:news.list",
				"banner",
				Array( 
					"ACTIVE_DATE_FORMAT" => "d.m.Y",
					"ADD_SECTIONS_CHAIN" => "N",
					"AJAX_MODE" => "N",
					"AJAX_OPTION_ADDITIONAL" => "",
					"AJAX_OPTION_HISTORY" => "N",
					"AJAX_OPTION_JUMP" => "N",
					"AJAX_OPTION_STYLE" => "N",
					"CACHE_FILTER" => "N",
					"CACHE_GROUPS" => "Y",
					"CACHE_TIME" => "3600",
					"CACHE_TYPE" => "A",
					"CHECK_DATES" => "Y",
					"COMPOSITE_FRAME_MODE" => "A",
					"COMPOSITE_FRAME_TYPE" => "AUTO",
					"DETAIL_URL" => "",
					"DISPLAY_BOTTOM_PAGER" => "Y",
					"DISPLAY_DATE" => "N",
					"DISPLAY_NAME" => "Y",
					"DISPLAY_PICTURE" => "Y",
					"DISPLAY_PREVIEW_TEXT" => "Y",
					"DISPLAY_TOP_PAGER" => "N",
					"FIELD_CODE" => array(0=>"",1=>"",),
					"FILTER_NAME" => "",
					"HIDE_LINK_WHEN_NO_DETAIL" => "N",
					"IBLOCK_ID" => $currentCity["IBLOCK_ACTIONS"]["VALUE"],
					"IBLOCK_TYPE" => "news",
					"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
					"INCLUDE_SUBSECTIONS" => "N",
					"MESSAGE_404" => "",
					// "NEWS_COUNT" => "4",
					"PAGER_BASE_LINK_ENABLE" => "N",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
					"PAGER_SHOW_ALL" => "N",
					"PAGER_SHOW_ALWAYS" => "N",
					"PAGER_TEMPLATE" => ".default",
					"PAGER_TITLE" => "Новости",
					"PARENT_SECTION" => "",
					"PREVIEW_TRUNCATE_LEN" => "",
					"PROPERTY_CODE" => array(0=>"",1=>"LINK",2=>"ZP",3=>"",),
					"SET_BROWSER_TITLE" => "N",
					"SET_LAST_MODIFIED" => "N",
					"SET_META_DESCRIPTION" => "N",
					"SET_META_KEYWORDS" => "N",
					"SET_STATUS_404" => "N",
					"SET_TITLE" => "N",
					"SHOW_404" => "N",
					"SORT_BY1" => "ACTIVE_FROM",
					"SORT_BY2" => "SORT",
					"SORT_ORDER1" => "DESC",
					"SORT_ORDER2" => "ASC",
					"STRICT_SECTION_CHECK" => "N",

					"SLIDER_TYPE" => "fixed",
					"SLIDER_ID" => "main-banner",
					"USE_FANCYBOX" => "Y",
					"PARENT_SECTION_CODE" => "", 
				)
			);?>
		</div>
	</section>

    <section class="section">
		<div class="container">
			<?php
			$APPLICATION->IncludeComponent(
				"bitrix:catalog.section",
				"",
				array(
					"IBLOCK_TYPE" => "catalog",
					"IBLOCK_ID" => 19,

					"FILTER_NAME" => "arrFilter",
					"INCLUDE_SUBSECTIONS" => "Y",

					"CACHE_TYPE" => "N",
					"CACHE_TIME" => "3600",
					"CACHE_FILTER" => "N",
					"CACHE_GROUPS" => "Y",

					"ELEMENT_SORT_FIELD" => "name",
					"ELEMENT_SORT_ORDER" => "asc",
					"ELEMENT_SORT_FIELD2" => "sort",
					"ELEMENT_SORT_ORDER2" => "asc",

					"PAGE_ELEMENT_COUNT" => 24,
					"LINE_ELEMENT_COUNT" => 3,
					"DISPLAY_TOP_PAGER" => "Y",
					"DISPLAY_BOTTOM_PAGER" => "Y",
					"PAGER_TEMPLATE" => "new",
					"PAGER_TITLE" => "Товары",
					"PAGER_SHOW_ALWAYS" => "Y",
					"PAGER_SHOW_ALL" => "N",
					"PAGER_BASE_LINK_ENABLE" => "N",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "3600",

					"PROPERTY_CODE" => array(
						"NEWPRODUCT",
						"SALELEADER",
						"SPECIALOFFER",
						"SALE",
						"DISCOUNT",
						"HIT",
						"REYTING_PRODAZH",
					),

					"PRICE_CODE" => array($currentCity["PRICE_CODE"]["VALUE"]),
					"USE_PRICE_COUNT" => "N",
					"SHOW_PRICE_COUNT" => "1",
					"PRICE_VAT_INCLUDE" => "Y",
					"CONVERT_CURRENCY" => "Y",
					"CURRENCY_ID" => "RUB",
					"SHOW_OLD_PRICE" => "Y",
					"SHOW_DISCOUNT_PERCENT" => "N",
					"COMPATIBLE_MODE" => "Y",  

					"BASKET_URL" => "/personal/cart/",
					"ACTION_VARIABLE" => "action",
					"PRODUCT_ID_VARIABLE" => "id",
					"PRODUCT_QUANTITY_VARIABLE" => "quantity",
					"PRODUCT_PROPS_VARIABLE" => "prop",
					"SECTION_ID_VARIABLE" => "SECTION_ID",
					"USE_PRODUCT_QUANTITY" => "Y",
					"ADD_PROPERTIES_TO_BASKET" => "Y",
					"PARTIAL_PRODUCT_PROPERTIES" => "Y",
					"PRODUCT_PROPERTIES" => array(),
					"OFFERS_CART_PROPERTIES" => "",

					"OFFERS_FIELD_CODE" => array("", ""),
					"OFFERS_PROPERTY_CODE" => array("", ""),
					"OFFERS_LIMIT" => "0",
					"OFFERS_SORT_FIELD" => "shows",
					"OFFERS_SORT_ORDER" => "asc",
					"OFFERS_SORT_FIELD2" => "shows",
					"OFFERS_SORT_ORDER2" => "asc",
					"PRODUCT_DISPLAY_MODE" => "N",
					"OFFER_ADD_PICT_PROP" => "-",
					"OFFER_TREE_PROPS" => "",

					"LABEL_PROP" => "-",
					"ADD_PICT_PROP" => "-",
					"PRODUCT_SUBSCRIPTION" => "N",
					"MESS_BTN_BUY" => "Купить",
					"MESS_BTN_ADD_TO_BASKET" => "В корзину",
					"MESS_BTN_DETAIL" => "Подробнее",
					"MESS_NOT_AVAILABLE" => "Нет в наличии",
					"HIDE_NOT_AVAILABLE" => "N",
					"HIDE_NOT_AVAILABLE_OFFERS" => "N",

					"SET_TITLE" => "Y",
					"SET_LAST_MODIFIED" => "N",
					"ADD_SECTIONS_CHAIN" => "Y",
					"SET_STATUS_404" => "N",
					"SHOW_404" => "N",
					"MESSAGE_404" => "",
					"SECTION_URL" => "",
					"DETAIL_URL" => "",
					"USE_MAIN_ELEMENT_SECTION" => "N",
				),
			$component
			);
			?>
    	</div>
	</section>

	<section class="section">
		<div class="container resizeble-container">
			<?$APPLICATION->IncludeComponent(
				"bitrix:news.list",
				"banner",
				Array( 
					"ACTIVE_DATE_FORMAT" => "d.m.Y",
					"ADD_SECTIONS_CHAIN" => "N",
					"AJAX_MODE" => "N",
					"AJAX_OPTION_ADDITIONAL" => "",
					"AJAX_OPTION_HISTORY" => "N",
					"AJAX_OPTION_JUMP" => "N",
					"AJAX_OPTION_STYLE" => "N",
					"CACHE_FILTER" => "N",
					"CACHE_GROUPS" => "Y",
					"CACHE_TIME" => "3600",
					"CACHE_TYPE" => "A",
					"CHECK_DATES" => "Y",
					"COMPOSITE_FRAME_MODE" => "A",
					"COMPOSITE_FRAME_TYPE" => "AUTO",
					"DETAIL_URL" => "",
					"DISPLAY_BOTTOM_PAGER" => "Y",
					"DISPLAY_DATE" => "N",
					"DISPLAY_NAME" => "Y",
					"DISPLAY_PICTURE" => "Y",
					"DISPLAY_PREVIEW_TEXT" => "Y",
					"DISPLAY_TOP_PAGER" => "N",
					"FIELD_CODE" => array(0=>"",1=>"",),
					"FILTER_NAME" => "",
					"HIDE_LINK_WHEN_NO_DETAIL" => "N",
					"IBLOCK_ID" => $currentCity["IBLOCK_ACTIONS"]["VALUE"],
					"IBLOCK_TYPE" => "news",
					"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
					"INCLUDE_SUBSECTIONS" => "N",
					"MESSAGE_404" => "",
					// "NEWS_COUNT" => "4",
					"PAGER_BASE_LINK_ENABLE" => "N",
					"PAGER_DESC_NUMBERING" => "N",
					"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
					"PAGER_SHOW_ALL" => "N",
					"PAGER_SHOW_ALWAYS" => "N",
					"PAGER_TEMPLATE" => ".default",
					"PAGER_TITLE" => "Новости",
					"PARENT_SECTION" => "",
					"PREVIEW_TRUNCATE_LEN" => "",
					"PROPERTY_CODE" => array(0=>"",1=>"LINK",2=>"ZP",3=>"",),
					"SET_BROWSER_TITLE" => "N",
					"SET_LAST_MODIFIED" => "N",
					"SET_META_DESCRIPTION" => "N",
					"SET_META_KEYWORDS" => "N",
					"SET_STATUS_404" => "N",
					"SET_TITLE" => "N",
					"SHOW_404" => "N",
					"SORT_BY1" => "ACTIVE_FROM",
					"SORT_BY2" => "SORT",
					"SORT_ORDER1" => "DESC",
					"SORT_ORDER2" => "ASC",
					"STRICT_SECTION_CHECK" => "N",

					"SLIDER_TYPE" => "adaptive",
					"SLIDER_ID" => "promo-banner",
					"USE_FANCYBOX" => "N",
					"PARENT_SECTION_CODE" => "", 
				)
			);?>
		</div>
	</section>
</div>