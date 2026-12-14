<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

use Bitrix\Main\ObjectException;
use Bitrix\Main\Type\DateTime;

/**
 * @var array $arResult
 */


    $arResult['ATT_EVENT_DATE_TEXT'] = '';
    $rawDate = (string)($arResult['PROPERTIES']['ATT_EVENT_DATE']['~VALUE'] ?? '');

    if ($rawDate !== '')
    {
         try {
            $date = DateTime::createFromUserTime($rawDate);
            $arResult['ATT_EVENT_DATE_TEXT'] = FormatDate('j F Y, H:i', $date->getTimestamp());
        } catch (ObjectException $e) {
            
        }
    }
        
   
