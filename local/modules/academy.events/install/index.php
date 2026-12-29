<?php
use Bitrix\Main\Config\Option;
use Bitrix\Main\IO\Directory;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Application;
use Bitrix\Main\Loader;
use Bitrix\Iblock\IblockTable;
use Bitrix\Iblock\TypeTable;
use Bitrix\Main\SystemException;
use Bitrix\Highloadblock\HighloadBlockTable;

use Academy\Events\RegistrationTable;
use Academy\Events\ParticipantTable;
use Academy\Events\MasterclassTable;
use Academy\Events\RegistrationMasterclassTable;

Loc::loadMessages(__FILE__);

class academy_events extends CModule
{
    public $MODULE_ID = 'academy.events';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME = 'Academy';
    public $PARTNER_URI = 'https://example.com';

    public function __construct()
    {
        $arModuleVersion = [];

        include __DIR__.'/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('ACADEMY_EVENTS_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('ACADEMY_EVENTS_MODULE_DESCRIPTION');

    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();
        $this->InstallFiles();
    }

    public function DoUninstall()
    {
        $this->UnInstallFiles();
        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallDB()
    {
        Loader::IncludeModule($this->MODULE_ID);

        if (!Loader::includeModule($this->MODULE_ID)) {
            Loader::registerAutoLoadClasses($this->MODULE_ID, [
                'Academy\Events\RegistrationTable' => 'lib/registrationtable.php',
                'Academy\Events\ParticipantTable' => 'lib/participanttable.php',
                'Academy\Events\MasterclassTable' => 'lib/masterclasstable.php',
                'Academy\Events\RegistrationMasterclassTable' => 'lib/registrationmasterclasstable.php',
            ]);
        }

        $connection = Application::getConnection();

        foreach($this->getEntityClasses() as $class){

            $entity = $class::getEntity();

            if(!$connection->isTableExists($entity->getDBTableName()))
            {
                    $entity->createDbTable();
            }
        }

        $this->addUserField('USER', 'UF_COMPANY', 'string', 'Компания');

        $this->addUserField(RegistrationTable::getUfId(), 'UF_MAHAGER_NOTE', 'string', 'Комментарий организатора');

        $iblock_Id = $this->installIblock();

        $venueTable = $this->installVenues();

        $this->InstallVenueProperty($iblock_Id, $venueTable);
        
        return true;
    }

    public function UnInstallDB()
    {
        Loader::IncludeModule($this->MODULE_ID);

        if (!Loader::includeModule($this->MODULE_ID)) {
            Loader::registerAutoLoadClasses($this->MODULE_ID, [
                'Academy\Events\RegistrationTable' => 'lib/registrationtable.php',
                'Academy\Events\ParticipantTable' => 'lib/participanttable.php',
                'Academy\Events\MasterclassTable' => 'lib/masterclasstable.php',
                'Academy\Events\RegistrationMasterclassTable' => 'lib/registrationmasterclasstable.php',
            ]);
        }
        
        $connection = Application::getConnection();

        foreach($this->getEntityClasses() as $class){
            $tableName = $class::getEntity()->getDBTableName();

            if($connection->isTableExists($tableName)){
                $connection->dropTable($tableName);
            }
        }
        
        (new CUserTypeEntity())->DropEntity(RegistrationTable::getUfId());

        Option::delete($this->MODULE_ID);

        return true;
    }

    private function getEntityClasses() : array
    {
        return [
            RegistrationTable::class,
            ParticipantTable::class,
            MasterclassTable::class,
            RegistrationMasterclassTable::class,
        ];
    }

    public function InstallFiles()
    {
        CopyDirFiles(
            __DIR__.'/components',
            $_SERVER['DOCUMENT_ROOT'].'/local/components',
            true,
            true
        );
        return true;
    }

    public function UnInstallFiles()
    {
        Directory::deleteDirectory($_SERVER['DOCUMENT_ROOT'] . '/local/components/academy/registration.list');
        Directory::deleteDirectory($_SERVER['DOCUMENT_ROOT'].'/local/components/academy/event.host');
        return true;
    }

    private function installIblock() : int
    {
        Loader::includeModule('iblock');

        if(!TypeTable::getByPrimary('events')->fetch()){
            $type = new CIBlockType();
            $typeAdd = $type->Add([
                'ID' => 'events',
                'SECTIONS' => 'Y',
                'LANG' => [
                    'ru' => [
                        'NAME' => 'Мероприятия',
                        'SECTION_NAME' => 'Раздел',
                        'ELEMENT_NAME' => 'Мероприятие',
                    ],
                ],
            ]);
            if(!$typeAdd){
                throw new SystemException($type->LAST_ERROR);
            }
        }

        $iblock = IblockTable::getList([
            'select' => ['ID', 'API_CODE'],
            'filter' => ['=IBLOCK_TYPE_ID' => 'events', '=CODE' => 'events'],
            
        ])->fetch();

        if($iblock){
            if($iblock['API_CODE' !== 'Events']){
                (new CIBlock())->Update($iblock['ID'], ['API_CODE' => 'Events']);
            }
            return (int)$iblock['ID'];
        }

        $iblockApi = new CIBlock();
        $iblockId = $iblockApi->Add([
            'IBLOCK_TYPE_ID' => 'events',
            'NAME' => 'Мероприятия',
            'CODE' => 'events',
            'API_CODE' => 'Events',
            'ACTIVE' => 'Y',
            'LID' => ['s1'],
            'GROUP_ID' => [2 => 'R'],
        ]);

        if(!$iblockId){
            throw new SystemException($iblockApi->LAST_ERROR);
        }

        $properties = [
            ['NAME'=>'Дата и время', 'CODE' => 'ATT_EVENT_DATE', 'PROPERTY_TYPE'=>'S', 'USER_TYPE'=>'DateTime'],
            ['NAME' => 'Лимит мест', 'CODE' => 'ATT_SEATS_LIMIT', 'PROPERTY_TYPE' => 'N'],
            ['NAME' => 'Ведущий', 'CODE' => 'ATT_HOST', 'PROPERTY_TYPE' => 'N', 'USER_TYPE' => 'UserID'],
            ['NAME'=> 'Формат', 'CODE' => 'ATT_FORMAT', 'PROPERTY_TYPE' => 'L', 'VALUES' => [
                ['VALUE' => 'Онлайн', 'XML_ID' => 'online', 'SORT' => 10],
                ['VALUE' => 'Офлайн', 'XML_ID' => 'offline', 'SORT' => 20],
            ]],
        ];
        
        foreach($properties as $prop){
            $propertyApi = new CIBlockProperty();
            if(!$propertyApi->Add(['IBLOCK_ID' => $iblockId, 'ACTIVE' => 'Y'] + $prop)){
                throw new SystemException($propertyApi->LAST_ERROR);                
            }
        }

        return $iblockId;

        
    }

    private function addUserField(string $entityId, string $fieldName, string $type, string $label, bool $mandatory = false) : void
    {
        $exists = CUserTypeEntity::GetList([], ['ENTITY_ID' => $entityId, 'FIELD_NAME' => $fieldName])->Fetch();

        if($exists) return;

        $fieldId = (new CUserTypeEntity())-> Add([
            'ENTITY_ID' => $entityId,
            'FIELD_NAME' => $fieldName,
            'USER_TYPE_ID' => $type,
            'MANDATORY' => $mandatory ? 'Y' : 'N',
            'EDIT_FORM_LABEL' => ['ru' => $label],
            'LIST_COLUMN_LABEL' => ['ru' => $label],
        ]);

        if(!$fieldId){
            global $APPLICATION;
            $exception = $APPLICATION->GetException();
            throw new SystemException($exception ? $exception->GetString() : 'Не удалось создать поле '. $fieldName);
        }


    }

    private function installVenues(): string
    {
        Loader::includeModule('highloadblock');

        $block = HighloadBlockTable::getList([
            'select' => ['ID', 'TABLE_NAME'],
            'filter' => ['=NAME' => 'AcademyEventsVenue'],
        ])->fetch();

        if(!$block){
            $result = HighloadBlockTable::add([
                'NAME' => 'AcademyEventsVenue',
                'TABLE_NAME' => 'academy_events_venue',
            ]);

            if(!$result->isSuccess()){
                throw new SystemException(implode('; ', $result->getErrorMessages()));
            }

            $block = ['ID' => $result->getId(), 'TABLE_NAME' => 'academy_events_venue'];
        }

        $entityId = HighloadBlockTable::compileEntityId($block['ID']);

        $this->addUserField($entityId, 'UF_NAME', 'string', 'Название', true);
        $this->addUserField($entityId, 'UF_XML_ID', 'string', 'Код', true);
        $this->addUserField($entityId, 'UF_CAPACITY', 'integer', 'Вместимость', true);

        return $block['TABLE_NAME'];
    }

    private function InstallVenueProperty(int $blockId, string $tableName) : void
    {
        $exists = CIBlockProperty::GetList([], ['IBLOCK_ID' => $blockId, 'CODE' => 'VENUE'])->Fetch();
        if($exists) return;

        $property = new CIBlockProperty();
        $propAdded = $property->Add([
            'IBLOCK_ID' => $blockId,
            'NAME' => 'Площадка',
            'CODE' => 'VENUE',
            'PROPERTY_TYPE' => 'S',
            'USER_TYPE' => 'directory',
            'USER_TYPE_SETTINGS' => ['TABLE_NAME' => $tableName],
        ]);

        if(!$propAdded){
            throw new SystemException($property->LAST_ERROR);
        }
    }
}