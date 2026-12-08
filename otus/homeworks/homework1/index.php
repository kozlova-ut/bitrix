<?
use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("ДЗ #1: Создание и настройка проекта в VScode");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');


?>
<h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

<h4 class="mb-3">Пояснительная записка</h4>
    <div>
        Развёрнута и настроена система Bitrix24 на хостинге Timeweb (продакшен) 
        и на локальной виртуальной машине (среда разработки).
        Создан git-репозиторий на GitHub, настроена связь между локальной разработкой 
        и продакшеном через GitHub.
        <br><br>
    GitHub: <a href="https://github.com/kozlova-ut/bitrix" target="_blank">https://github.com/kozlova-ut/bitrix</a>.
</div>
<br>
<br>
<hr>




<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>