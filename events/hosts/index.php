<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

$APPLICATION->SetTitle("Наши ведущие");
?>
<p class="events-lab">
	 Кто ведет мероприятия и к кому обращаться с вопросами по программе.
</p>
<?$APPLICATION->IncludeComponent(
	"academy:event.host", 
	".default", 
	[
		"COMPONENT_TEMPLATE" => ".default",
		"USER_ID" => "1",
		"SHOW_POSITION" => "Y",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600",
		"SHOW_PHOTO" => "Y"
	],
	false
);?>
<?$APPLICATION->IncludeComponent(
	"academy:event.host", 
	"compact", 
	[
		"COMPONENT_TEMPLATE" => "compact",
		"USER_ID" => "2",
		"SHOW_POSITION" => "Y",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "3600",
		"SHOW_PHOTO" => "Y"
	],
	false
);?>

<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';