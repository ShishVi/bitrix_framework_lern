<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Text\HtmlFilter;

/**
 * @var array $arParams
 * @var array $arResult
 */
?>

<div class="academy-event-host" id="host-<?=(int)$arParams['USER_ID']?>">
    <?if($arResult['PHOTO_SRC'] !== '' && $arParams['SHOW_PHOTO'] === 'Y'):?>
        <img class="academy-event-host__photo" src="<?=HtmlFilter::encode($arResult['PHOTO_SRC'])?>" alt="<?=HtmlFilter::encode($arResult['NAME'])?>">
    <?endif;?>
    <div class="academy-event-host__label"><?=Loc::getMessage('ACADEMY_EVENT_HOST_LABEL')?></div>
    <div class="academy-event-host__name"><?=HtmlFilter::encode($arResult['NAME'])?></div>
    <?if($arParams['SHOW_POSITION'] === 'Y' && $arResult['POSITION'] !== ''):?>
        <div class="academy-event-host__position"><?=HtmlFilter::encode($arResult['POSITION'])?></div>
    <?endif;?>
</div>