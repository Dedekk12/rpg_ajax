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
        return $this->inventarioDao->inserir($inventario);
    }

    public function listar(){
        return $this->inventarioDao->listar();
    }

    public function update(Inventario $inventario){
        return $this->inventarioDao->update($inventario);
    }

    public function delete(int $id){
        return $this->inventarioDao->delete($id);
    }
    

    public function getInventarioDao(): InventarioDao
    {
        return $this->inventarioDao;
    }

    public function setInventarioDao(InventarioDao $inventarioDao): self
    {
        $this->inventarioDao = $inventarioDao;

        return $this;
    }
}