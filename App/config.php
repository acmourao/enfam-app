<?php

use Monolog\Handler\StreamHandler;
use Monolog\Logger;

session_start();

$instance = $_SESSION["logger"];

if ($instance == null) {
    $instance = new Logger('app');
    $_SESSION["logger"] = $instance;
    $instance->pushHandler(new StreamHandler(__DIR__ . '/app.log', \Monolog\Level::Info));
    $instance->info("Inicializando session ... " . session_id());
}

define("PATH_VIEW", dirname(__FILE__) . '/');

date_default_timezone_set('America/Sao_Paulo');

$MAX_LISTA = 10;

$debug = true;
