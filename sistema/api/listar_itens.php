<?php

require_once(__DIR__ . "/../controller/ItemController.php");

$controller = new ItemController();

$tipo = 0;

if(isset($_GET["tipo"]))
     $tipo = $_GET["tipo"];


// print "<pre>";
// print_r($controller->listarPorTipo("A"));
// print "</pre>";

$itens = $controller->listarPorTipo($tipo);

print json_encode($itens, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);