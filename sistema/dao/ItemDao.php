<?php
require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Arma.php");
require_once(__DIR__ . "/../model/Armadura.php");
require_once(__DIR__ . "/../model/Pocao.php");
class ItemDao
{
    public function list(string $tipo = 'P')
    {
        try {
            switch ($tipo) {
                case 'A':
                    $sql = "SELECT i.nome, i.descricao, i.peso, i.preco,i.tipo,
                            a.dano, a.tipoDano , a.bonus as bonus_arma
                            FROM `Item` i
                            JOIN `Arma` a ON i.id_arma = a.id";
                    break;

                case 'D':
                    $sql = "SELECT i.nome, i.descricao, i.peso, i.preco,i.tipo,
                            d.defesa, d.material
                            FROM `Item` i
                            JOIN `Armadura` d ON i.id_armadura = d.id";
                    break;
                default:
                    $sql = "SELECT i.nome, i.descricao, i.peso, i.preco,i.tipo,
                            p.efeito, p.bonus as bonus_pocao
                            FROM `Item` i
                            JOIN `Pocao` p ON i.id_pocao = p.id";
                    break;
            }

            $conn = Connection::getConnection();
            $stm = $conn->prepare($sql);
            $stm->execute();
            $dados = $stm->fetchAll();

            return !empty($this->map($dados)) ? $this->map($dados) : null;
        } catch (PDOException $e) {
            $erro = "Erro ao listar dados de item!";
            if (AMB_DEV)
                $erro .= "<br>" . $e->getMessage();

            return $erro;
        }
    }
    public function listarPorTipo(string $tipo){
        $sql = "";
        switch($tipo){
            case "A":
                //arma
                $sql = "SELECT i.*, a.dano as arma_dano, a.tipoDano as arma_tipo_dano, a.bonus as arma_bonus
                        FROM item i
                        JOIN arma a on (a.id = i.id_arma)";
                break;
            case "P":
                $sql = "SELECT i.*, p.efeito as pocao_efeito, p.bonus as pocao_bonus
                        FROM item i
                        JOIN pocao p on (p.id = i.id_pocao)";
                break;
            case "D":
                $sql = "SELECT i.*,  d.defesa as armadura_defesa, d.material as armadura_material
                        FROM item i
                        JOIN armadura d on (d.id = i.id_armadura)";
        }

        $conn = Connection::getConnection();
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll();
        return $result;
    }
    private function map(array $dados)
    {
        $items = [];
        foreach ($dados as $d) {
            switch ($d["tipo"]) {
                case 'A':
                    $item = new Arma();
                    $item->setDano($d["dano"])
                        ->setTipoDano($d["tipoDano"])
                        ->setBonus($d["bonus"]);
                    break;

                case 'D':
                    $item = new Armadura();

                    $item->setDefesa($d["defesa"])
                        ->setMaterial($d['material']);
                    break;

                default:
                    $item = new Pocao();
                    $item->setBonus($d['bonus_pocao'])
                        ->setEfeito($d['efeito']);
                    break;
            }

            $item->setNome($d['nome'])
                ->setDescricao($d['descricao'])
                ->setPeso($d['peso'])
                ->setPreco($d['preco'])
                ->setTipo($d['tipo']);

            $items[] = $item;
        }

        return $items;
    }
}