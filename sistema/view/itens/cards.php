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
        <option>---- SELECIONE O TIPO DE ITEM ----</option>
        <option value="A">Armas</option>
        <option value="D">Armaduras</option>
        <option value="P">Poções</option>
    </select>
</form>

<div class="d-flex justify-content-center" id="container-card">
    <div class="card mt-5" style="width: 18rem;" id="divCard">
        <img src="<?= BASE_URL ?>assets/no_image.png" class="card-img-top" alt="..." id="cardImg">
        <div class="card-body" id="cardBody" style="color: --bs-light-text-emphasis;">
            <h5 class="card-title" id="cardTitle">Modelo de item generico</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Nome: <br>
                    <p id="cardName"></p>
                </li>
                <li class="list-group-item">Descrição : <br>
                    <p id="cardDesc"></p>
                </li>
            </ul>
        </div>
    </div>
</div>





<script src="<?= BASE_URL ?>view/itens/js/script.js"></script>
<?php
include_once(__DIR__ . "/../include/footer.php");
?>