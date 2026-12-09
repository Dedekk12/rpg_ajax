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
    public function insert(Inventario $inventario)
    {
        try {
            $sql = "INSERT INTO `Inventario` (id_personagem, `id_item`, `quantidade`) 
                VALUES (:id_personagem, :id_item, :quantidade)
                ON DUPLICATE KEY UPDATE `quantidade` = VALUES(`quantidade`) + :quantidade";
            $stm = $this->conn->prepare($sql);
            $stm->bindValue(":id_personagem", $inventario->getIdPersonagem());
            $stm->bindValue(":id_item", $inventario->getItens()[0]["item"]->getId());
            $stm->bindValue(":quantidade", $inventario->getItens()[0]["quantidade"]);
            $stm->execute();

            return null;
        } catch (PDOException $e) {
            $erro = "Erro ao inserir dados no inventario";
            if (AMB_DEV) {
                $erro .= "<br>" . $e->getMessage();
            }
    
            return $erro;
        }
    }

    public function listByPersonagem(int $id)
    {
        try {
            $sql = "SELECT inv.id as inv_id, inv.id_personagem as id_personagem ,i.id as i_id,i.nome, inv.quantidade as qtd, i.peso as peso
            FROM `Inventario` inv
            JOIN `Item` i
            ON i.id = inv.id_item
            WHERE inv.id_personagem = :id";
            $stm = $this->conn->prepare($sql);
            $stm->bindValue(":id", $id);
            $stm->execute();
            $dados = $stm->fetchAll();



            return !empty($this->map($dados)) ? $this->map($dados) : null;
        } catch (PDOException $e) {
            $erro = "Erro ao listar dados de inventario!";
            if (AMB_DEV)
                $erro .= "<br>" . $e->getMessage();

            return $erro;
        }
    }

    public function listByPersonagemItem(int $id, int $idItem)
    {
        try {
            $sql = "SELECT inv.id as inv_id, inv.id_personagem as id_personagem ,i.id as i_id,i.nome, inv.quantidade as qtd, i.peso as peso
            FROM `Inventario` inv
            JOIN `Item` i
            ON i.id = inv.id_item
            WHERE inv.id_personagem = :id
            AND i.id = :id_item";
            $stm = $this->conn->prepare($sql);
            $stm->bindValue(":id", $id);
            $stm->bindValue(":id_item", $idItem);
            $stm->execute();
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
    public function delete(int $idPerso, int $idItem)
    {
        try {
            $sql = "DELETE FROM `Inventario`
                    WHERE id_personagem = :idPerso
                    AND id_item = :idItem";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(":idPerso", $idPerso);
            $stmt->bindValue(":idItem", $idItem);
            return $stmt->execute();
        } catch (PDOException $e) {
            $erro = "Erro ao deletar item de inventario!!";
            if (AMB_DEV)
                $erro .= "<br>" . $e ->getMessage();

            return $erro;
            
        }
    }


    private function map(array $dados)
    {
        $items = [];
        if (!empty($dados)) {


            foreach ($dados as $d) {

                $objItem = new Item();
                $objItem->setNome($d["nome"])
                    ->setId($d["i_id"])
                    ->setPeso($d["peso"]);
                $item["item"] = $objItem;
                $item["quantidade"] = $d["qtd"];

                array_push($items, $item);
            }

            $inv = new Inventario();
            $inv->setItens($items)
                ->setId($d["inv_id"])
                ->setIdPersonagem($d["id_personagem"]);

            return $inv;
        }
        return [];
    }
}