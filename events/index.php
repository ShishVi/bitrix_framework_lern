<?php
require $_SERVER['DOCUMENT_ROOT']. '/bitrix/header.php';
$APPLICATION->SetTitle('Афиша');
$APPLICATION->SetPageProperty('title', 'Афиша мероприятий - ближайшие события!');
$APPLICATION->SetPageProperty('description', 'Расписание ближайших мероприятий и запись на них!');
?>
<?php
$GLOBALS['limitedFilter'] = ['>PROPERTY_ATT_SEATS_LIMIT' => 0];
?>
<p class="event-leads">
	<a href="/events/online/">Только онлайн-мероприятия</a>
</p>
<?
$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"afisha", 
	[
		"IBLOCK_TYPE" => "events",
		"IBLOCK_ID" => "1",
		"FILTER_NAME" => 'limitedFilter',
		"COMPONENT_TEMPLATE" => "afisha",
		"NEWS_COUNT" => "10",
		"SORT_BY1" => "PROPERTY_ATT_EVENT_DATE",
		"SORT_ORDER1" => "ASC",		
		"PROPERTY_CODE" => [
			0 => "ATT_EVENT_DATE",
			1 => "ATT_SEATS_LIMIT",
			2 => "ATT_FORMAT",			
		],		
		"DETAIL_URL" => "/events/detail.php?CODE=#ELEMENT_CODE#",		
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600",
		"CACHE_GROUPS" => "Y",		
		"SET_TITLE" => "N",		
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",		
	],
	false
);
?>

<?php require $_SERVER['DOCUMENT_ROOT']. '/bitrix/footer.php';