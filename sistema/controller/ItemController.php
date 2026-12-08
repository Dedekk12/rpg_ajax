<?php

require_once(__DIR__ . "/../dao/ItemDao.php");

class ItemController{
    private ItemDao $itemDao;

    public function __construct()
    {
        $this->itemDao = new ItemDao();
    }

    public function listarPorTipo(string $tipo= 'P')
    {
        return $this->itemDao->listByType($tipo);
    }
}
