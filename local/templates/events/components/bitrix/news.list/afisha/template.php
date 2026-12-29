<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Text\HtmlFilter;
/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
?>
<div class="events-list">
<?if(empty ($arResult['ITEMS'])):?>
	<p class="events-list__empty"><?=Loc::getMessage('EVENTS_LIST_EMPTY')?></p>
<?endif;?>
<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	?>
	<article class="events-list__item" id="<?=$this->GetEditAreaId($arItem['ID'])?>">
		<h2 class="events-list__title">
			<a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a>
		</h2>
		<?if($arItem['ATT_EVENT_DATE_TEXT'] !== ''):?>
			<p class="events-list__date"><?=HtmlFilter::encode($arItem['ATT_EVENT_DATE_TEXT'])?></p>
		<?endif;?>
		<?if(isset($arItem['DISPLAY_PROPERTIES']['ATT_FORMAT'])):?>
			<p class="events-list__format"><?=$arItem['DISPLAY_PROPERTIES']['ATT_FORMAT']['DISPLAY_VALUE']?></p>
		<?endif;?>
		<div class="events-list__preview"><?=$arItem['PREVIEW_TEXT']?></div>
	</article>
	
	<?endforeach;?>
<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<br /><?=$arResult["NAV_STRING"]?>
<?endif;?>
</div>
