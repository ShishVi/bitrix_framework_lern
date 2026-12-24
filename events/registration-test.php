<?php
use Academy\Events\MasterclassTable;
use Academy\Events\ParticipantTable;
use Academy\Events\RegistrationTable;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Loader;
use Bitrix\Main\Application;
use Bitrix\Main\Text\HtmlFilter;
use Academy\Events\RegistrationService;
use Bitrix\Iblock\Elements\ElementEventsTable;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->SetTitle('Проверка заявок');

Loader::requireModule('academy.events');

RegistrationTable::update(8, ['STATUS' => RegistrationTable::STATUS_CANCELLED]);

$service = new RegistrationService();

$result = $service->register(
    2,
    (int)CurrentUser::get()->getId(),
    'pavel@example.com',
    ['Павел Смирнов', 'Мария Петрова']
);

$events = ElementEventsTable::query()
    ->setSelect(['NAME', 'ATT_SEATS_LIMIT', 'ATT_EVENT_DATE'])
    ->where('ACTIVE', true)
    ->where('ATT_SEATS_LIMIT.VALUE', '>', 0)
    ->setOrder(['ATT_EVENT_DATE.VALUE' => 'ASC'])
    ->FetchCollection();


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
if($events){
    foreach($events as $event){
       echo HtmlFilter::encode($event->getName()).' - '.HtmlFilter::encode($event->get('ATT_SEATS_LIMIT')?->getValue()). ' мест<br>'; 
    }
}
?>

<?php

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
?>