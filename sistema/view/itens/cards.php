<?php
require_once(__DIR__ . "/../../util/Config.php");



include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");
?>
<span id="confUrlBase" data-url-base="<?= BASE_URL ?>"></span>
<form action="#" class="d-flex flex-column  align-items-center">

    <h2>Modelos de Card de itens : </h2>
    <select name="selTipo" id="selTipo" class="form-select" onchange="alterCardAsync()"
        style="width: 20vw;">
        <option style="color:black;">---- SELECIONE O TIPO DE ITEM ----</option>
        <option value="A" style="color: black;">Armas</option>
        <option value="D" style="color:black;">Armaduras</option>
        <option value="P" style="color:black;">Poções</option>
    </select>
</form>

<div class="d-flex justify-content-center" id="container-card">
    
</div>





<script src="<?= BASE_URL ?>view/itens/js/script.js"></script>
<?php
include_once(__DIR__ . "/../include/footer.php");
?>