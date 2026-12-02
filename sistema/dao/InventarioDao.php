<?php

require_once(__DIR__ . "/../util/Connection.php");
class InventarioDao{

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::getConnection();
    }
    public function inserir($inventario){}
    public function listar(){}
    public function update($inventario){}
    public function delete($id){}
}