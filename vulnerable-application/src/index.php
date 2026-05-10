<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// routing primitivo
$controller = isset($_GET['c'])
    ? $_GET['c']
    : 'thread';

$action = isset($_GET['a'])
    ? $_GET['a']
    : 'index';

require_once
    "controllers/" .
    $controller .
    "-controller.php";

// nome da função
$function = $action . "Action";

// executa action
$function();