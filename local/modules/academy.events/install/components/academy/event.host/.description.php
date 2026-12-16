<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}
use Bitrix\Main\Localization\Loc;

$arComponentDescription = [
    'NAME' => Loc::getMessage('ACADEMY_EVENT_HOST_NAME'),
    'DESCRIPTION' => Loc::getMessage('ACADEMY_EVENT_HOST_DESCRIPTION'),
    'PATH' => [
        'ID' => 'academy',
        'NAME' => Loc::getMessage('ACADEMY_EVENT_HOST_PATH'),
    ],
];