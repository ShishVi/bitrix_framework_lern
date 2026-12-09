<?php
require $_SERVER['DOCUMENT_ROOT']. '/bitrix/header.php';
$APPLICATION->SetTitle('Афиша');
$APPLICATION->SetPageProperty('title', 'Афиша мероприятий - ближайшие события!');
$APPLICATION->SetPageProperty('description', 'Расписание ближайших мероприятий и запись на них!');
?>

<p class="events-lead">Ближайшие мероприятия и запись участников!</p>

<!-- пусто: страница еще не задала свойство -->
<p><?= \Bitrix\Main\Text\HtmlFilter::encode((string)$APPLICATION->GetPageProperty('description')) ?></p>

<!-- значение страницы: подставится после выполнения страницы -->
<p><?php $APPLICATION->ShowProperty('description'); ?></p>
<?php require $_SERVER['DOCUMENT_ROOT']. '/bitrix/footer.php';