<?php
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true){
    die();
}

use Bitrix\Main\Text\HtmlFilter;

/**
 * @var array $arResult
 */

if(empty($arResult))
{
    return;
}
?>

<nav class="events-sidemenu">
    <ul class="enets-sidemenu__list">
        <?foreach($arResult as $item):?>
            <li class="events-sidemenu__item<?=$item['SELECTED'] ? ' events-sidemenu__item--active' : ''?>">
                <a href="<?=HtmlFilter::encode($item['LINK'])?>"><?=HtmlFilter::encode($item['TEXT'])?></a>
            </li>
        <?endforeach;?>
    </ul>

</nav>