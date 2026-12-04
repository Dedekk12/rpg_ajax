<?php

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Inventario.php");
require_once(__DIR__ . "/../model/Item.php");
class InventarioDao
{

    private ?PDO $conn;

    public function __construct()
    {
        $this->conn = Connection::getConnection();
    }
    public function insert(Inventario $inventario) {}

    public function listByPersonagem(int $id) {
        try {
            $sql = "SELECT i.id as i_id,i.nome, inv.quantidade as qtd 
            FROM `Inventario` inv
            JOIN `Item` i
            ON i.id = inv.id_item
            WHERE id_personagem = :id";
            $stm = $this->conn->prepare($sql); 
            $stm->execute([":id"=>$id]);
            $dados = $stm->fetchAll();

            return !empty($this->map($dados)) ? $this->map($dados) : null;

        } catch (PDOException $e) {
            $erro = "Erro ao listar dados de inventario!";
            if (AMB_DEV)
                $erro .= "<br>" . $e->getMessage();

            return $erro;
        }
    }

    public function update($inventario) {}
    public function delete($id) {}


    private function map(array $dados){
        $items=[];

        foreach ($dados as $d) {

            $objItem = new Item();
            $objItem->setNome($d["nome"])
            ->setId($d["i_id"]);
            $item["item"] = $objItem;
            $item["quantidade"] = $d["qtd"];

            array_push($items,$item);
        }

        $inv = new Inventario();
        $inv->setItens($items);

        return $inv;
    }
}