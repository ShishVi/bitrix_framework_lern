<?php
use Academy\Events\MasterclassTable;
use Academy\Events\ParticipantTable;
use Academy\Events\RegistrationTable;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Loader;
use Bitrix\Main\Application;
use Bitrix\Main\Text\HtmlFilter;
use Academy\Events\RegistrationService;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->SetTitle('Проверка заявок');

Loader::requireModule('academy.events');

RegistrationTable::update(8, ['STATUS' => RegistrationTable::STATUS_CANCELLED]);

$service = new RegistrationService();

$result = $service->register(
    2,
    (int)CurrentUser::get()->getId(),
    'pavel@example.com',
    ['Павел Смирнов', 'Мария Петрова', 'влад Конюхов', 'Дамир Пупкин']
);

?>

<?php if( $result->isSuccess()):?>
    <p>Заявка принята, номер <?=(int)$result->getId()?></p>
<?php else:?>
    <ul>
        <?php foreach($result->getErrorMessages() as $message):?>
            <li><?=HtmlFilter::encode($message);?></li>
        <?php endforeach; ?>
    </ul>
<?php endif;?>
<!-- <?php
$connection = Application::getConnection();
$tracker = $connection->startTracker(true);

RegistrationTable::getList([
    'select' => ['ID', 'USER_LOGIN' => 'USER.LOGIN'],
    'filter' => ['=EVENT_ID' => 1],
])->fetchAll();

foreach($tracker->getQueries() as $query){
    echo HtmlFilter::encode($query->getSql()).' - '.round($query->getTime(), 4). ' c<br>';
}

?> -->

<?php

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
?>