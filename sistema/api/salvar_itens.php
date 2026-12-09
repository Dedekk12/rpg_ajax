<?php

require_once(__DIR__ . "/../model/Inventario.php");
require_once(__DIR__ . "/../controller/InventarioController.php");
require_once(__DIR__ . "/../model/Item.php");
// print "<pre>";
// print_r($_POST);
// print "</pre>";

$idPerso = (is_numeric($_POST["idPerso"]) && ($_POST["idPerso"] > 0)) ? $_POST["idPerso"] : NULL;

// print "IDPERSO =  $idPerso";

$qtd = (is_numeric($_POST["qtd"]) && $_POST["qtd"] > 0) ? $_POST["qtd"] : 0;
// print "qtd = $qtd";
$idItem = (is_numeric($_POST["idItem"]) && ($_POST["idItem"] > 0)) ? $_POST["idItem"] : 0;
// print "iditem = $idItem";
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

// print_r($inventario);

$erros = $inventarioController->inserir($inventario);

$msgErro = implode("<br>", $erros);

print $msgErro;
