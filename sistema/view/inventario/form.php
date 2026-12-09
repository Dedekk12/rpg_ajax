<?php
require_once(__DIR__ . "/../../util/Config.php");
include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");

?>

<span id="confUrlBase" data-url-base="<?= BASE_URL ?>"></span>

<h2>Inserir Item</h2>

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
                <label for="selTipo" class="form-label">Tipo :</label>
                <select name="tipo" class="form-select" onchange="listarItemAsync()" id="selTipo">
                    <option style="color: black;" selected>---SELECIONE UM TIPO---</option>
                    <option style="color: black;" value="A">Arma</option>
                    <option style="color: black;" value="D">Armadura</option>
                    <option style="color: black;" value="P">Poção</option>
                </select>
            </div>


            <div>
                <label for="selItem" class="form-label">Item :</label>
                <select id="selItem" name="item" class="form-select"
                    idSelecionada="<?= ($inv && $inv->getItens()[0]["item"]) ? $inv->getItens()[0]["item"]->getId() : 0 ?>">
                    <option value="">---SELECIONE UM ITEM---</option>
                </select>
            </div>

            <input type="hidden" name="forca"
                value="<?= $forca; ?>">

            <input type="hidden" name="personagem"
                value="<?= $idPerso; ?>">



            <button type="submit" class="btn btn-success mt-3">Gravar</button>
            <button type="button" class="btn btn-secondary mt-3" onclick="inserirItemAsync()">Gravar Ajax</button>


        </form>
    </div>

    <div class="col-6">
        <?php if ($msgErro): ?>
                <div class="alert alert-danger">
                    <?php echo $msgErro; ?>
                </div>
            <?php endif; ?>
        <div id="divMsgErro" class="alert alert-danger" style="display: none;">
            
        </div>
    </div>
</div>


<script src="<?= BASE_URL ?>view/inventario/js/style.js"></script>
<script src="<?= BASE_URL ?>view/inventario/js/inventario.js"></script>
<?php
include_once(__DIR__ . "/../include/footer.php");
?>