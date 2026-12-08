<?php
require_once(__DIR__ . "/../../util/Connection.php");
require_once(__DIR__ . "/../../controller/PersonagemController.php");
require_once(__DIR__ . "/../../util/Config.php");

$personagemController = new PersonagemControll();

$personagens = $personagemController->listar();

// print_r($personagens);
include_once(__DIR__ . "/../include/header.php");
include_once(__DIR__ . "/../include/menu.php");
?>

<div class="d-flex justify-content-center align-items-center">
    <table class="table table-striped table-dark"
        <thead>
        <tr>
            <th>ID</th>
            <th>NOME</th>
            <th>FORÇA</th>
            <th>AGILIDADE</th>
            <th>MENTAL</th>
            <th>GÊNERO</th>
            <th>RAÇA</th>
            <th>DEFESA</th>
            <th>MANA</th>
            <th>VIGOR</th>
            <th>Inventario</th>
        </tr>
        </thead>

        <tbody>
            <?php foreach ($personagens as $p): ?>
                <tr>
                    <td><?= $p->getId() ?></td>
                    <td><?= $p->getNome() ?></td>
                    <td><?= $p->getForca() ?></td>
                    <td><?= $p->getAgilidade() ?></td>
                    <td><?= $p->getMental() ?></td>
                    <td><?= $p->getGeneroDesc() ?></td>
                    <td><?= $p->getRaca()->getNome() ?></td>
                    <td><?= $p->calcDefesa() ?></td>
                    <td><?= $p->calcMana() ?></td>
                    <td><?= $p->calcVigor() ?></td>
                    <td><button class="btn btn-outline-light">
                            <a href="<?= BASE_URL ?>view/inventario/listar.php?id=<?= $p->getId() ?>&forca=<?= urlencode($p->getForca()) ?>">
                                <img src="<?= BASE_URL ?>/assets/bag_detalhada.png"
                                    style="height: 5vh; mix-blend-mode: hard-light;"
                                    alt="">Texto Provisório
                            </a>
                        </button>
                    </td>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<?php
include_once(__DIR__ . "/../include/footer.php");
?>