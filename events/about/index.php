<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';

use Academy\Events\Settings;
use Bitrix\Main\Loader;
use Bitrix\Main\Text\HtmlFilter;

$APPLICATION->SetTitle('О мероприятиях');
$APPLICATION->SetPageProperty('slogan', 'Узнайте, как устроены наши события');

$organizerEmail = Loader::includeModule('academy.events') ? Settings::getOrganizerEmail() : '';
$showOrganizerEmail = Loader::includeModule('academy.events') ? Settings::isOrganizerEmailVisible() : false;
?>
<p class="events-lead">Как проходят наши мероприятия и как на них записаться.</p>

<?php if($organizerEmail !== '' && $showOrganizerEmail):?>
    <p>
        Вопросы по мероприятиям:
        <a href="mailto:<?=HtmlFilter::encode($organizerEmail)?>"><?=HtmlFilter::encode($organizerEmail)?></a>
    </p>
<?php endif;?>


<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';?>