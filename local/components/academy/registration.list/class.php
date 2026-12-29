<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

use Academy\Events\RegistrationTable;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\ORM\Fields\ExpressionField;
use Bitrix\Highloadblock\HighloadBlockTable;

class AcademyRegistrationListComponent extends CBitrixComponent
{
    public function executeComponent()
    {
        if(!Loader::includeModule('academy.events')){
            return;
        }

        $user_id = (int)CurrentUser::get()->getId();

        $this->arResult['AUTHORIZED'] = $user_id > 0;

        if($user_id > 0){

            $filter = ['=USER_ID' => $user_id];

            $navigation = new PageNavigation('registrations');
            $navigation
                ->setPageSize(5)
                ->setRecordCount(RegistrationTable::getCount($filter))
                ->initFromUri();

            $registrations = RegistrationTable::getList([
                'select' => ['ID', 'EVENT_ID', 'EVENT.NAME', 'EVENT.VENUE', 'STATUS', 'CREATED_AT'],
                'filter' => $filter, 
                'order' => ['CREATED_AT' => 'DESC', 'ID' => 'DESC'],
                'offset' => $navigation->getOffset(),
                'limit' => $navigation->getLimit(),
            ])->fetchCollection();

            $registrations->fill(['PARTICIPANTS', 'MASTERCLASSES']);

            $venueCodes = [];

            foreach($registrations as $registration){
                $code = $registration->getEvent()?->getVenue()?->getValue();

                if(!empty($code)){
                    $venueCodes[$code] = $code; 
                }
            }

            $venuesByXML_ID = [];

            if(!empty($venueCodes) && Loader::includeModule('highloadblock')){
                $block = HighloadBlockTable::getList([    
                    'filter' => ['=NAME'=> 'AcademyEventsVenue']
                ])->fetch();

                if($block){
                    $blockClass = HighloadBlockTable::compileEntity($block)->getDataClass();

                    $venueRows = $blockClass::query()
                        ->setSelect(['ID', 'UF_NAME', 'UF_XML_ID', 'UF_CAPACITY'])
                        ->whereIn('UF_XML_ID', array_values($venueCodes))
                        ->fetchAll();

                    foreach ($venueRows as $row) {
                        $venuesByXmlId[$row['UF_XML_ID']] = $row;
                    }
                }

                $eventVenues = [];
                foreach ($registrations as $registration) {
                    $event = $registration->getEvent();
                    if ($event) {
                        $code = $event->getVenue()?->getValue();
                        $eventVenues[$event->getId()] = $venuesByXmlId[$code] ?? null;
                    }
                }
            }

            $this->arResult['REGISTRATIONS'] = $registrations;
            $this->arResult['NAVIGATION'] = $navigation;
            $this->arResult['EVENT_VENUES'] = $eventVenues;

            $stats = RegistrationTable::query()
                ->registerRuntimeField(new ExpressionField('CNT', 'COUNT(*)'))
                ->setSelect(['STATUS', 'CNT'])
                ->where('USER_ID', $user_id)
                ->setGroup('STATUS')
                ->fetchAll();
                
            $this->arResult['STATS'] = $stats;
        }

        $this->includeComponentTemplate();
    }
}