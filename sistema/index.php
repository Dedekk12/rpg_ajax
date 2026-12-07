<?php
require_once(__DIR__ . "/util/Config.php");
include_once(__DIR__ . "/view/include/header.php");
include_once(__DIR__ . "/view/include/menu.php");
?>


<main class="d-flex align-items-center flex-grow-1">
    <div class="container d-flex justify-content-center">
        <!-- <div class="card" style="width: 18rem;">
                <img src="..." class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                    <a href="#" class="btn btn-primary">Go somewhere</a>
                </div>
            </div> -->
        <div class="d-flex flex-column text-center">
            
            <img src="assets/slime.png" alt="" class="itemMenu">
            <a href="view/personagem/listar.php"><button class="btn  brn-sm btn-outline-success get-started ">Iniciar</button></a>
        </div>
    </div>
</main> 

<?php
include_once(__DIR__ . "/view/include/footer.php");
?>