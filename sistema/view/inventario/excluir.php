<?php

require_once(__DIR__ . "/../../controller/InventarioController.php");

$idPerso = isset($_GET['idPerso']) && is_numeric($_GET['idPerso']) ? trim($_GET['idPerso']) : 0;
$idItem = isset($_GET['idItem']) && is_numeric($_GET['idItem']) ? trim($_GET['idItem']) : 0;

$forca = isset($_GET['forca']) && is_numeric($_GET['forca']) ? trim($_GET['forca']) : 0;

$invController = new InventarioController();

$itemPerso = $invController->listarPorPersonagemItem($idPerso, $idItem);

$invController->delete($idPerso, $itemPerso->getitens()[0]["item"]->getId());
header("location: " . BASE_URL . "/view/inventario/listar.php?id=" . $idPerso . "&forca=" . $forca);
