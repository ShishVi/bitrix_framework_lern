<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

use Bitrix\Main\ObjectException;
use Bitrix\Main\Type\DateTime;

/**
 * @var array $arResult
 */

foreach($arResult['ITEMS'] as &$item)
{
    $item['ATT_EVENT_DATE_TEXT'] = '';

    $rawDate = (string)($item['PROPERTIES']['ATT_EVENT_DATE']['~VALUE'] ?? '');

    if($rawDate === ''){
        continue;
    }

    try {
        $date = DateTime::createFromUserTime($rawDate);
        $item['ATT_EVENT_DATE_TEXT'] = FormatDate('j F Y, H:i', $date->getTimestamp());
    } catch (ObjectException $e) {
        
    }
}