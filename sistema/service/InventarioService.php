<?php

require_once(__DIR__ . "/../model/Inventario.php");
class InventarioService{
    public static function validar(Inventario $inventario){
        $erros = array();

        if(empty($inventario->getItens())){
            array_push($erros, "O inventário não pode estar vazio!!!");
        }
        else{
            if(!($inventario->getItens()[0]["quantidade"] > 0)){
                array_push($erros, "É necessário informar quantidade!!!");
            }
            if(!($inventario->getItens()[0]["item"]->getId() > 0) or !($inventario->getItens()[0]["item"])){
                array_push($erros, "É necessário informar um item!"); 
            }
        }


        return $erros;
    }
}