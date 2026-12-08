<?php
require_once( __DIR__ . "/../controller/ItemController.php");

//pegando tipo...
$tipo = '';
if(isset($_GET["tipo"]))
    $tipo = $_GET["tipo"];



$json = [];
switch ($tipo) {
    case 'A':
        $json = [
            "nome" => "Arma generíca",
            "descricao" => "útil para realizar ataques",
            "image" => "assets/cajado.jpeg"
        ];
        break;
    
    case 'D':
        $json = 
        [
            "nome" => "Armadura porque sim",
            "descricao" => "defende porque não",
            "image" => "assets/armor.png"
        ];
        break;

    case 'P':
        $json = [
            "nome" => "poção",
            "descricao"=> "h²o",
            "image" => "assets/potion.png"
        ];
        break;

    default:
        $json = [
            "nome" => "genérico",
            "descricao" => "simples",
            "image" => "assets/no_image.png"
        ];
        break;

}

echo json_encode($json, 
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
