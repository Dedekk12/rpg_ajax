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

    public function update(Inventario $inventario){
        return $this->inventarioDao->update($inventario);
    }

    public function delete(int $id){
        return $this->inventarioDao->delete($id);
    }
    
}