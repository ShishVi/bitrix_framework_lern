<?php
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

use Academy\Events\RegistrationTable;
use Bitrix\Main\Loader;
use Bitrix\Main\Text\HtmlFilter;

$APPLICATION->SetTitle('Проверка заявок');

Loader::requireModule('academy.events');

$result = RegistrationTable::add([
    'EVENT_ID' => 1,
    'NAME' => '       Владимир Смирнов ',
    'EMAIL' => 'VLadimir@example.com',
    'SEATS' => 5
]);

$saved = $result->isSuccess() ? RegistrationTable::getByPrimary($result->getId())->fetch() : [];

$update = RegistrationTable::update(1, ['STATUS' => RegistrationTable::STATUS_CONFIRMED]);

$update_100000 = RegistrationTable::update(100000, ['STATUS' => RegistrationTable::STATUS_CONFIRMED]);

//echo $update_100000->isSuccess();
//echo $update_100000->getAffectedRowsCount();

$delete = RegistrationTable::delete(1);

echo $delete->isSuccess();


?>

<?php if($result->isSuccess()):?>
    <p> Заявка принята, номер: <?=(int)$result->getId()?></p>
    <ul>
        <?php foreach($saved as $field => $value):?>
            <li><?=HtmlFilter::encode($field.' : '.$value)?></li>
        <?php endforeach;?>
    </ul>
<?php else: ?>
    <ul>
        <?php foreach($result->getErrorMessages() as $message):?>
            <li><?=HtmlFilter::encode($message)?></li>
        <?php endforeach;?>
    </ul>
<?php endif;?>

<?php if($update->isSuccess()):?>
    <p> Изменилось количество строк: <?=(int)$update->getAffectedRowsCount()?></p>
<?php endif;?>

<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';