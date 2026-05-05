<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// routing primitivo
$controller = isset($_GET['c']) ? $_GET['c'] : 'auth';
$action = isset($_GET['a']) ? $_GET['a'] : 'index';

require_once "controllers/" . $controller . "-" ."controller.php";

// nome da função estilo antigo
$function = $action . "Action";

// chama diretamente (sem validação 😈)
$function();