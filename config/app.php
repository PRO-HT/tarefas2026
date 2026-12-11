<?php 


// arquivo mestre que prepara tudo antes da página abrir
// teste

session_start();

$pagina = $_SERVER["SCRIPT_NAME"];
$pasta = dirname($pagina);
define("BASE_URL", $pasta . "/");

require_once __DIR__ . "/connection.php";
require_once __DIR__ . "/helpers.php";

