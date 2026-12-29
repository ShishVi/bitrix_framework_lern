<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

use Bitrix\Main\Text\HtmlFilter;

/**
 * @var array $arResult
 * @var CMain $APPLICATION
 */
?>
<?php if(!$arResult['AUTHORIZED']):?>
    <p>Войдите, чтобы увидеть заявки</p>
<?php else:?>    
    <?php if(empty($arResult['STATS'])): ?>
        <div class="academy-registration">
            <p>
               Заявок пока нет!
            </p>          
        </div>
    <?php else:?>
         <?php if(!empty($arResult['STATS']) && is_array($arResult['STATS'])):?>
            <?php foreach($arResult['STATS'] as $status):?>
            <div class="academy-registration">
                <p>
                    Статус
                    <span class="events-status events-status--<?= HtmlFilter::encode(strtolower($status['STATUS'])) ?>"><?=HtmlFilter::encode($status['STATUS'])?></span>
                </p>
                <p>
                    Количество
                    <span class="events-status"><?=$status['CNT']?></span>
                </p>
            </div>
            <?php endforeach;?>
        <?php endif;?>         
        <?php foreach($arResult['REGISTRATIONS'] as $registration):?>
            
            <div class="academy-registration">
                <p>
                    Заявка № <?= (int)$registration->getId() ?> <?=HtmlFilter::encode($registration->getEvent()?->getName())?>
                    <span> Площадка: <?= empty($arResult['EVENT_VENUES'][$registration->getEventId()]['UF_NAME']) ? 'Не указано!' : HtmlFilter::encode($arResult['EVENT_VENUES'][$registration->getEventId()]['UF_NAME'])?></span>
                    <span>Вместимость площадки: <?= empty($arResult['EVENT_VENUES'][$registration->getEventId()]['UF_NAME']) ? '-' : HtmlFilter::encode($arResult['EVENT_VENUES'][$registration->getEventId()]['UF_CAPACITY'] . ' мест')?></span>
                    <span class="events-status events-status--<?= HtmlFilter::encode(strtolower($registration->getStatus())) ?>"><?= HtmlFilter::encode($registration->getStatus()) ?></span>
                </p>
                <ul>
                    <?php foreach ($registration->getParticipants() as $participant): ?>
                        <li><?= HtmlFilter::encode($participant->getName()) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>
                    <?php foreach ($registration->getMasterclasses() as $masterclass): ?>
                        <?= HtmlFilter::encode($masterclass->getTitle()) ?><br>
                    <?php endforeach; ?>
                </p>
            </div>
        <?php endforeach;?>
    <?php endif;?>   
     <?php
    $APPLICATION->IncludeComponent('bitrix:main.pagenavigation', '', [
        'NAV_OBJECT' => $arResult['NAVIGATION'],
        'SEF_MODE' => 'N',
    ]);
    ?>

<?php endif;?>