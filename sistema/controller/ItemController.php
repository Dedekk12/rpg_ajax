<?php

require_once(__DIR__ . "/../dao/ItemDao.php");

class ItemController{
    private ItemDao $itemDao;

    public function __construct()
    {
        $this->itemDao = new ItemDao();
    }
    public function listarPorTipo($tipo){
        return $this->itemDao->listarPorTipo($tipo);
    }
}
