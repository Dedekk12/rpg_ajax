<?php
require_once(__DIR__ . "/../../util/Config.php");
include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");


$idPerso = 0;

if (isset($_GET["id"])) {
    $idPerso = is_numeric($_GET["id"]) ? $_GET["id"] : 0;
} else {
    header("location: " . BASE_URL . "view/personagem/listar.php");
    exit;
}
?>

<span id="confUrlBase" data-url-base="<?= BASE_URL ?>"></span>

<h2><?= !$inv || $inv->getId() <= 0 ? 'Adicionar ' : 'Alterar' ?> Item</h2>

<div class="row mb-3">
    <div class="col-6 ps-5">
        <form name="frmCadastroItem" method="post">

            <div class="mt-3">
                <label for="quantidade" class="form-label ">Quantidade : </label>
                <input name="quantidade" value="<?= $inv ? $inv->getItens()[0]["quantidade"] : 0 ?>" id="quantidade"
                    type="range" class="form-range" min="1" max="10" step="1">
                <output for="quantidade" id="rangeValue" aria-hidden="true"></output>
            </div>


            <div class="mt-3">
                <select name="tipo" class="form-select" onchange="listarItemAsync()">
                    <option style="color: black;" selected>---Selecione Tipo---</option>
                    <option style="color: black;" value="A">Arma</option>
                    <option style="color: black;" value="D">Armadura</option>
                    <option style="color: black;" value="P">Poção</option>
                </select>
            </div>


            <div>
                <label for="selTipo" class="form-label">Item :</label>
                <select id="selTipo" name="item" class="form-control"
                    idSelecionada="<?= ($inv && $inv->getItens()[0]["item"]) ? $inv->getItens()[0]["item"]->getId() : 0 ?>">

                </select>
            </div>


            <input type="hidden" name="personagem"
                value="<?= $idPerso; ?>">

            <input type="hidden" name="id"
                value="<?php echo ($inv ? $inv->getId() : 0); ?>">

            <button type="submit" class="btn btn-success mt-3">Gravar</button>
            <button type="button" class="btn btn-secondary mt-3" onclick="salvarTurma()">Gravar Ajax</button>


        </form>
    </div>
</div>


<script src="<?= BASE_URL ?>view/inventario/js/style.js"></script>
<?php
include_once(__DIR__ . "/../include/footer.php");
?>