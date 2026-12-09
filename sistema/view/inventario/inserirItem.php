<?php
require_once (__DIR__ . "/../../model/Inventario.php");
require_once (__DIR__ . "/../../model/Item.php");
require_once (__DIR__ . "/../../controller/InventarioController.php");

$msgErro = null;
$inv = null;
$idPerso =0;

if (isset($_GET["id"])) {
    $idPerso = is_numeric($_GET["id"]) ? $_GET["id"] : null;
    $forca = is_numeric($_GET["forca"]) ? $_GET["forca"] : null;
    
} else {
    // header("location: " . BASE_URL . "view/personagem/listar.php");
    // exit;
}

if(isset($_POST["quantidade"]))
{
    $qtd = is_numeric($_POST["quantidade"]) ? $_POST["quantidade"] : null;
    $idPerso = is_numeric($_POST["personagem"]) ? $_POST["personagem"] : 0; 
    $idItem = is_numeric($_POST["item"]) ? $_POST["item"] : null;
    $forca = is_numeric($_POST["forca"]) ? $_POST["forca"] : null;

    //criar obj inventario
    $inv = new Inventario();
    $inv->setIdPersonagem($idPerso);

    if ($idItem) {
        $objItem = new Item();
        $objItem->setId($idItem);
        $item = ["item" => $objItem, "quantidade" =>$qtd];
        $inv->setItens([$item]);
    }        

        
    $invCont = new InventarioController();
    $erros = $invCont->inserir($inv);

    if(empty($erros)) {
        header("location: " . BASE_URL . "/view/inventario/listar.php?id=" . $idPerso . "&forca" . $forca);
        exit;
    }

    //print_r($erros);
    $msgErro = implode("<br>", $erros);
}

include_once(__DIR__ . "/form.php");

?>