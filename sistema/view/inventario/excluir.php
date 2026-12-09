<?php

require_once(__DIR__ . "/../../controller/InventarioController.php");

$idPerso = isset($_GET['idPerso']) && is_numeric($_GET['idPerso']) ? trim($_GET['idPerso']) : 0;
$idItem = isset($_GET['idItem']) && is_numeric($_GET['idItem']) ? trim($_GET['idItem']) : 0;
$invController = new InventarioController();

print_r($itemPerso = $invController->listarPorPersonagemItem($idPerso, $idItem));

print_r($invController->delete($idPerso, $itemPerso->getitens()[0]["item"]->getId()));
//header("location:listar.php");
