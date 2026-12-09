<?php

require_once(__DIR__ . "/../dao/InventarioDao.php");
require_once(__DIR__ . "/../model/Inventario.php");
class InventarioController{
    private InventarioDao $inventarioDao;

    public function __construct()
    {
        $this->inventarioDao = new InventarioDao();

    }
    public function inserir(Inventario $inventario){
        return $this->inventarioDao->insert($inventario);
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