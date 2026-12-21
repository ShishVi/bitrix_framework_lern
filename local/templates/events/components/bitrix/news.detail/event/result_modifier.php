<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

use Bitrix\Main\ObjectException;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UserTable;

/**
 * @var array $arResult
 */

    $host_id = (int)($arResult['PROPERTIES']['ATT_HOST']['VALUE'] ?? 0);
    if($host_id > 0){
        $user = UserTable::query()
        ->setSelect(['NAME', 'LAST_NAME'])
        ->where('ID', $host_id)
        ->where('ACTIVE', 'Y')
        ->fetch();

        if($user){
            $arResult['HOST']['NAME'] = (string)($user['NAME'] .' '. $user['LAST_NAME']);
            $arResult['HOST']['URL'] = $host_id ? '/events/hosts/#host-'.$host_id : '/enent/hosts/';
        }
    }   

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
        
   
