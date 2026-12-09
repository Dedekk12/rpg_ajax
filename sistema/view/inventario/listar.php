<?php
require_once(__DIR__ . "/../../util/Connection.php");
require_once(__DIR__ . "/../../controller/InventarioController.php");
require_once(__DIR__ . "/../../util/Config.php");

$invController = new InventarioController();

$items = [];
$inv = [];
$forca = 0;
$carga = 0;
$id = 0;

if (isset($_GET["id"])) {

    $id = $_GET["id"];
    $forca = $_GET["forca"];

    print $id;
    print $forca;

    
    $inv = $invController->listarPorPersonagem($id);

    if(!empty($inv)){
        $carga = $inv->calcCarga($forca);

        $items = $inv->getItens();
    }

    
} else {
    header("Location: " . BASE_URL . "/view/personagem/listar.php");
    exit;
}

// print_r($personagens);
include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");
?>

<div class="">
    <table class="table table-striped-columns table-dark"
        <thead>
        <tr>
            <td>ID</td>
            <td>Item</td>
            <td>Quantidade</td>
            <td>Carga : <?= ($carga["ocupada"] ?? 0) . "/" . ($carga["max"] ?? 0) . "(" . ($carga["estado"] ?? 0) . ")" ?></td>
            <td></td>
        </tr>
        </thead>

        <tbody>
            <?php foreach ($items as $i): ?>
                <tr>
                    <td><?= $i["item"]->getId() ?></td>
                    <td><?= $i["item"]->getNome() ?></td>
                    <td><?= $i["quantidade"] ?></td>
                    <td><?= $i["item"]->getPeso() * $i["quantidade"]?></td>
                    <td><a href="excluir.php?idItem=<?= $i["item"]->getId() ?>&idPerso=<?= $id ?>&forca=<?= $forca ?>" onclick="return confirm('Confirma a exclusão do item?')">Excluir</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

        <a href="<?= BASE_URL ?>view/personagem/listar.php"><button class="btn btn-outline-secondary">Voltar</button></a>
        <a href="<?= BASE_URL ?>view/inventario/inserirItem.php?id=<?= $id ?? 0 ?>&forca=<?= $forca ?? 0 ?>" ><button class="btn btn-outline-success">Adicionar Item</button></a>


</div>


<?php
include_once(__DIR__ . "/../include/footer.php");
?>