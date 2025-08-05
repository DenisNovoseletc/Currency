<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_before.php");

use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

if (!Loader::includeModule('custom.currency')) {
    ShowError(Loc::getMessage('CUSTOM_CURRENCY_MODULE_NOT_INSTALLED'));
    return;
}

$APPLICATION->SetTitle(Loc::getMessage('CUSTOM_CURRENCY_ADMIN_TITLE'));

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_admin_after.php");

// Здесь можно добавить административный интерфейс
?>

<div class="adm-detail-content">
    <div class="adm-detail-content-item-block">
        <div class="adm-detail-content-item-block-title">
            <?=Loc::getMessage('CUSTOM_CURRENCY_ADMIN_INFO')?>
        </div>
        <div class="adm-detail-content-item-block-content">
            <p><?=Loc::getMessage('CUSTOM_CURRENCY_ADMIN_DESCRIPTION')?></p>
            <p><a href="/currency.php" target="_blank"><?=Loc::getMessage('CUSTOM_CURRENCY_ADMIN_LINK')?></a></p>
        </div>
    </div>
</div>

<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_admin.php");
?> 