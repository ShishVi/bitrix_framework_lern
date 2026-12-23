<?php
require $_SERVER['DOCUMENT_ROOT']. '/bitrix/header.php';


use Academy\Events\RegistrationTable;
use Bitrix\Main\Text\HtmlFilter;
use Bitrix\Main\Loader;
use Bitrix\Main\ORM\Fields\ExpressionField;
use Bitrix\Main\Application;
use Bitrix\Main\DB\SqlExpression;
use Bitrix\Main\Context;
use Bitrix\Main\Engine\CurrentUser;

$APPLICATION->SetTitle('Отчет по заявкам');
$APPLICATION->AddChainItem('Отчет по заявкам');

Loader::requireModule('academy.events');

if(!CurrentUser::get()->isAdmin()){
    echo 'Отчет доступен только администратору!';
    return;
}

$request = Context::getCurrent()->getRequest();
$status = $request->getQuery('status');

$allowed = [
    RegistrationTable::STATUS_NEW,
    RegistrationTable::STATUS_CONFIRMED,
    RegistrationTable::STATUS_CANCELLED,
];
if(!in_array($status, $allowed, true)){
    $status = RegistrationTable::STATUS_CONFIRMED;
}
$connection = Application::getConnection();
$tracker = $connection->startTracker(true);

$sql = new SqlExpression('SELECT EVENT_ID, COUNT(*) as CNT, SUM(SEATS) AS TOTAL_SEATS FROM ?#'
.' WHERE STATUS = ?s GROUP BY EVENT_ID ORDER BY EVENT_ID',
RegistrationTable::getTableName(),
$status
);

$result = $connection->query($sql)->fetchAll();
?>

<div class="events-table-wrap">    
    <?php if(count($result ?? []) > 0):?>
        <h2>Выбранный статус заявок <?=HtmlFilter::encode($status)?></h2>
    <table>
        <thead>
            <tr>
                <td>Мероприятие</td>
                <td>Заявки, кол</td>
                <td>Всего мест</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach($result as $row):?>            
            <tr>
                <td><?=$row['EVENT_ID']?></td>
                <td><?=$row['CNT']?></td>
                <td><?=$row['TOTAL_SEATS']?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <div>Заявок со статусом <?=HtmlFilter::encode($status)?> пока нет!</div>
    <?php endif;?> 
</div>

<?php
foreach ($tracker->getQueries() as $query)
{
    echo HtmlFilter::encode($query->getSql()) . ' — ' . round($query->getTime(), 4) . ' с<br>';
}
?>

<?php require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php'?>