<?php

require_once(__DIR__ . "/../model/Inventario.php");
require_once(__DIR__ . "/../controller/InventarioController.php");
require_once(__DIR__ . "/../model/Item.php");
// print "<pre>";
// print_r($_POST);
// print "</pre>";

$idPerso = $_POST["idPerso"];
$qtd = $_POST["qtd"];
$idItem = $_POST["idItem"];

$inventario = new Inventario();
$inventario->setIdPersonagem($idPerso);

$item = [];
$item["quantidade"] = $qtd;

$itemObj = new Item();
$itemObj->setId($idItem);

$item["item"] = $itemObj;

$itemMatriz[0] = $item;

$inventario->setItens($itemMatriz);

$inventarioController = new InventarioController();

$inventarioController->inserir($inventario);