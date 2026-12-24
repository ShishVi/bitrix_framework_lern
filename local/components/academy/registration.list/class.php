<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

use Academy\Events\RegistrationTable;
use Bitrix\Main\Engine\CurrentUser;
use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\ORM\Fields\ExpressionField;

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
                'select' => ['ID', 'EVENT_ID', 'EVENT.NAME', 'STATUS', 'CREATED_AT'],
                'filter' => $filter,
                'order' => ['CREATED_AT' => 'DESC', 'ID' => 'DESC'],
                'offset' => $navigation->getOffset(),
                'limit' => $navigation->getLimit(),
            ])->fetchCollection();

            $registrations->fill(['PARTICIPANTS', 'MASTERCLASSES']);

            $this->arResult['REGISTRATIONS'] = $registrations;
            $this->arResult['NAVIGATION'] = $navigation;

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