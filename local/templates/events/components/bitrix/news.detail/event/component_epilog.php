<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

/**
 * @var array|false $templateData;
 * @global Cmain $APPLICATION;
 */

if(is_array($templateData) && isset($templateData['BROWSER_TITLE'])){
    $APPLICATION->SetPageProperty('title', $templateData['BROWSER_TITLE']);
}