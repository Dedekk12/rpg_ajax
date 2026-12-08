<?php
require_once (__DIR__ . "/../../model/Inventario.php");
require_once (__DIR__ . "/../../model/Item.php");
require_once (__DIR__ . "/../../controller/InventarioController.php");

$msgErro = null;
$inv = null;

if(isset($_POST["quantidade"]))
{
    $qtd = is_numeric($_POST["quantidade"]) ? $_POST["quantidade"] : null;
    $idPerso = is_numeric($_POST["personagem"]) ? $_POST["personagem"] : 0; 
    $idItem = is_numeric($_POST["item"]) ? $_POST["item"] : 0;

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

    // if(empty($erros)) {
    //     header("location: listar.php?id=" . $idPerso);
    //     exit;
    // }

    //print_r($erros);
    // $msgErro = implode("<br>", $erros);
}

include_once(__DIR__ . "/form.php");

?>