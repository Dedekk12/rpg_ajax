<?php
require_once( __DIR__ . "/../controller/ItemController.php");

//pegando tipo...
$tipo = '';
if(isset($_GET["tipo"]))
    $tipo = $_GET["tipo"];

//saida
$itenCont = new ItemController();
$itens = $itenCont->listarPorTipo($tipo);

echo json_encode($itens, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);