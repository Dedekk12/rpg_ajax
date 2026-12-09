<?php

require_once(__DIR__ . "/../dao/InventarioDao.php");
require_once(__DIR__ . "/../model/Inventario.php");
require_once(__DIR__ . "/../service/InventarioService.php");
class InventarioController{
    private InventarioDao $inventarioDao;

    public function __construct()
    {
        $this->inventarioDao = new InventarioDao();

    }
    public function inserir(Inventario $inventario){
        $erros = InventarioService::validar($inventario);
        if(!empty($erros))
            return $erros;
        $erroBanco = $this->inventarioDao->insert($inventario);
        if($erroBanco)
            return $erroBanco;

        return array();
    }

    public function listarPorPersonagem(int $id){
        return $this->inventarioDao->listByPersonagem($id);
    }

    public function listarPorPersonagemItem(int $id, int $idItem){
        return $this->inventarioDao->listByPersonagemItem($id, $idItem);
    }

    public function update(Inventario $inventario){
        return $this->inventarioDao->update($inventario);
    }

    public function delete(int $idPerso, int $idItem){
        return $this->inventarioDao->delete($idPerso, $idItem);
    }
    
}