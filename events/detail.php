<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

use Bitrix\Main\Context;

$request = Context::getCurrent()->getRequest();

$APPLICATION->IncludeComponent(
	"bitrix:news.detail", 
	"event", 
	[
		"IBLOCK_TYPE" => "events",
		"IBLOCK_ID" => "1",
		"ELEMENT_CODE" => $request->getQuery("CODE"),
		"COMPONENT_TEMPLATE" => "event",
		"ELEMENT_ID" => $_REQUEST["ELEMENT_ID"],
		"CHECK_DATES" => "Y",		
		"PROPERTY_CODE" => [
			0 => "ATT_EVENT_DATE",
			1 => "ATT_SEATS_LIMIT",
			2 => "ATT_FORMAT",			
		],
		"IBLOCK_URL" => "",
		"DETAIL_URL" => "",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600",
		"CACHE_GROUPS" => "Y",
		"SET_TITLE" => "Y",
		"SET_CANONICAL_URL" => "N",
		"SET_BROWSER_TITLE" => "Y",
		"BROWSER_TITLE" => "-",
		"SET_META_KEYWORDS" => "Y",
		"META_KEYWORDS" => "-",
		"SET_META_DESCRIPTION" => "Y",
		"META_DESCRIPTION" => "-",
		"SET_LAST_MODIFIED" => "N",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"ADD_ELEMENT_CHAIN" => "Y",
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"USE_PERMISSIONS" => "N",
		"STRICT_SECTION_CHECK" => "N",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"USE_SHARE" => "N",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Страница",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"SET_STATUS_404" => "Y",		
		"MESSAGE_404" => "Мероприятие не найдено!"
	],
	false
);


?>



<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';?>