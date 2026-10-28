<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

\App\Debug\Log::cleanLog('custom_' . date("d.m.Y"));

LocalRedirect('/otus/homeworks/homework2/');