<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$file = $_SERVER["DOCUMENT_ROOT"] . '/local/logs/exceptions.log';
$fp = fopen($file, 'w');
fclose($fp);

LocalRedirect('/otus/homeworks/homework2/');