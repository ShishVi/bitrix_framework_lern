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
use Bitrix\Highloadblock\HighloadBlockTable;

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php';
$APPLICATION->SetTitle('Проверка заявок');

Loader::requireModule('academy.events');

RegistrationTable::update(8, ['STATUS' => RegistrationTable::STATUS_CANCELLED]);

$service = new RegistrationService();

/* $result = $service->register(
    1,
    (int)CurrentUser::get()->getId(),
    'pavel@example.com',
    ['Дмитрий Смирнов', 'Анастасия Павлова', 'Евгений Кузнецов']
); */

$events = ElementEventsTable::query()
    ->setSelect(['NAME', 'ATT_SEATS_LIMIT', 'ATT_EVENT_DATE'])
    ->where('ACTIVE', true)
    ->where('ATT_SEATS_LIMIT.VALUE', '>', 0)
    ->setOrder(['ATT_EVENT_DATE.VALUE' => 'ASC'])
    ->FetchCollection();

    $user_id = (int)CurrentUser::get()->getId();
    
    $registrations = RegistrationTable::query()
    ->setSelect([
        'ID',
        'EVENT_ID',
        'EVENT.NAME',
        'EVENT.VENUE',
        'USER.NAME',
        'USER.LAST_NAME',
        'USER.UF_COMPANY',
        'STATUS',
        'CREATED_AT',
    ])
    ->where('USER_ID', $user_id)
    ->setOrder(['CREATED_AT' => 'DESC', 'ID' => 'DESC'])
    ->fetchCollection();

/* $block = HighloadBlockTable::getList([    
    'filter' => ['=NAME'=> 'AcademyEventsVenue']
])->fetch();
if($block){
    $blockClass = HighloadBlockTable::compileEntity($block)->getDataClass();
    
    foreach(['main_hall' => 'Большой зал', 'small_hall' => 'Малый зал', 'online_studio' => 'Онлайн студия'] as $key => $hall){
        $blockClass::add(['UF_NAME' => $hall, 'UF_XML_ID' => $key]);
    }
    

} */

?>



<?php
if($events){
    foreach($events as $event){
       echo HtmlFilter::encode($event->getName()).' - '.HtmlFilter::encode($event->get('ATT_SEATS_LIMIT')?->getValue()). ' мест<br>'; 
    }
}
?>

<?php 
if($registrations){
    foreach($registrations as $registration){
       echo  'Заявка №' .(int)$registration->getId() .' '. HtmlFilter::encode($registration->getEvent()?->getName().' Имя '.$registration->getUser()?->getName() . ' ' . $registration->getUser()?->getLastName().' Компания '.$registration->getUser()?->getUfCompany()).'<br>'; 
    }
}
?>

<?php

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php';
?>