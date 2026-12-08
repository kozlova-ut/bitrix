<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Врачи");
$APPLICATION->SetAdditionalCSS('/doctors/style.css');

use Bitrix\Main\Loader;
Loader::includeModule('iblock');

$path = trim($_GET['path'] ?? '', '/');

if (empty($path)) {
    require __DIR__ . '/list.php';
} else {
    require __DIR__ . '/detail.php';
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>