<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
use Academy\Events\RegistrationTable;
use Bitrix\Main\Text\HtmlFilter;
use Bitrix\Main\Loader;
use Bitrix\Main\ORM\Fields\ExpressionField;

Loader::includeModule('academy.events');

$APPLICATION->SetTitle('Мои заявки');

$APPLICATION->IncludeComponent(
    'academy:registration.list',
    '.default',
    []
);


require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';?>