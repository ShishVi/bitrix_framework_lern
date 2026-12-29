<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Text\HtmlFilter;

/** @var array $arResult */

$props = $arResult['DISPLAY_PROPERTIES'];
$templateData = [
	'BROWSER_TITLE' => !empty($arResult['ATT_EVENT_DATE_TEXT']) ? $arResult['NAME'].' - '.HtmlFilter::encode($arResult['ATT_EVENT_DATE_TEXT'])
	: $arResult['NAME'],
];
?>

<article class="event-card">
	<dl class="event-card__facts">
		<?if(!empty($arResult['ATT_EVENT_DATE_TEXT'])):?>
			<dt>Дата и время</dt>
			<dd><?=HtmlFilter::encode($arResult['ATT_EVENT_DATE_TEXT'])?></dd>
		<?endif;?>
		<?foreach(['ATT_FORMAT', 'ATT_SEATS_LIMIT'] as $code):?>
			<?if(isset($props[$code])):?>
			<dt><?=$props[$code]['NAME']?></dt>
			<dd><?=$props[$code]['DISPLAY_VALUE']?></dd>
		<?endif;?>
		<?endforeach;?>
		<?if(isset($arResult['HOST'])):?>
			<dt>Ведущий</dt>
			<dd><a href="<?=$arResult['HOST']['URL']?>"><?=$arResult['HOST']['NAME']?></a></dd>
		<?endif;?>
	</dl>
	<div class="event-card__text"><?=$arResult['DETAIL_TEXT']?></div>
	<p>
		<a href="<?=$arResult['LIST_PAGE_URL']?>">Вся афиша</a>
	</p>
</article>
