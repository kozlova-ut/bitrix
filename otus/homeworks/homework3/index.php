<?

use Bitrix\Main\Page\Asset;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php"); ?>
<?php
$APPLICATION->SetTitle("ДЗ #3: Связывание моделей");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');

?>
    <h1 class="mb-3"><? $APPLICATION->ShowTitle() ?></h1>

    <h4 class="mb-3">Пояснительная записка</h4>
    <div>
        Созданы две модели: DoctorsPropertyValuesTable (инфоблок «Врачи», ID 17) и MedservicesPropertyValuesTable (инфоблок «Процедуры», ID 16).<br>
        Обе наследуются от AbstractIblockPropertyValuesTable и используют D7 (ReferenceField, runtimeField).<br>
        Настроен роутинг /doctors/{NAME}. Логика разделена на list.php и detail.php.
    </div>
    <br>
    <br>
    <hr>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-success text-white">
            Файлы проекта
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item list-group-item-action">
                <a target="_blank" href="/services/lists/17/view/0/"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Список врачей
                </span>
                    <span class="badge bg-primary">
                   Ссылка на просмотр
                </span>
                </a>
            </li>
            <li class="list-group-item list-group-item-action">
                <a target="_blank" href="/services/lists/16/view/0/"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Список процедур
                </span>
                    <span class="badge bg-success">
                   Ссылка на просмотр
                </span>
                </a>
            </li>
            <li class="list-group-item list-group-item-action">
                <a target="_blank" href="/doctors/"
                   class="d-flex justify-content-between align-items-center">
                <span>
                    Врачи и процедуры
                </span>
                    <span class="badge bg-secondary">
                   Ссылка на просмотр
                </span>
                </a>
            </li>
            <li class="list-group-item">
                <span>
                    Ссылки на просмотр кода основных файлов ДЗ (связь таблиц и ORM)
                </span>
                <ul style="padding-left:0; margin-top:10px;">
                    <li class="list-group-item list-group-item-action">
                        <a target="_blank" href="/bitrix/admin/fileman_file_view.php?path=/local/App/Models/Lists/DoctorsPropertyValuesTable.php"
                        class="d-flex justify-content-between align-items-center">
                            <span>DoctorsPropertyValuesTable.php</span>
                            <span class="badge bg-warning">файл в админке</span>
                        </a>
                    </li>
                    <li class="list-group-item list-group-item-action">
                        <a target="_blank" href="/bitrix/admin/fileman_file_view.php?path=/local/App/Models/Lists/MedservicesPropertyValuesTable.php"
                        class="d-flex justify-content-between align-items-center">
                            <span>MedservicesPropertyValuesTable.php</span>
                            <span class="badge bg-warning">файл в админке</span>
                        </a>
                    </li>
                    <li class="list-group-item list-group-item-action">
                        <a target="_blank" href="/bitrix/admin/fileman_file_view.php?path=/local/App/Models/AbstractIblockPropertyValuesTable.php"
                        class="d-flex justify-content-between align-items-center">
                            <span>AbstractIblockPropertyValuesTable.php</span>
                            <span class="badge bg-warning">файл в админке</span>
                        </a>
                    </li>
                    <li class="list-group-item list-group-item-action">
                        <a target="_blank" href="/bitrix/admin/fileman_file_view.php?path=/doctors/index.php"
                        class="d-flex justify-content-between align-items-center">
                            <span>index.php — роутинг (list/detail)</span>
                            <span class="badge bg-warning">файл в админке</span>
                        </a>
                    </li>
                    <li class="list-group-item list-group-item-action">
                        <a target="_blank" href="/bitrix/admin/fileman_file_view.php?path=/doctors/list.php"
                        class="d-flex justify-content-between align-items-center">
                            <span>list.php — список врачей</span>
                            <span class="badge bg-warning">файл в админке</span>
                        </a>
                    </li>
                    <li class="list-group-item list-group-item-action">
                        <a target="_blank" href="/bitrix/admin/fileman_file_view.php?path=/doctors/detail.php"
                        class="d-flex justify-content-between align-items-center">
                            <span>detail.php — страница врача</span>
                            <span class="badge bg-warning">файл в админке</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>


<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>