<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>
<?php
$APPLICATION->SetTitle("Добавление в лог");

\App\Debug\Log::addLog('Открыта страница writelog.php');
?>
    <ul class="list-group">
        <li class="list-group-item">
            <a href="/local/logs/custom_<?= date("d.m.Y") ?>.log">Файл лога</a>,
            в лог добавленно 'Открыта страница writelog.php'
        </li>
    </ul>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>