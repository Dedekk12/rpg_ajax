<?php

require_once(__DIR__ . "/../model/Inventario.php");
class InventarioService{
    public static function validar(Inventario $inventario){
        $erros = array();

        if(empty($inventario->getItens())){
            array_push($erros, "O inventário não pode estar vazio!!!");
        }


        return $erros;
    }
}