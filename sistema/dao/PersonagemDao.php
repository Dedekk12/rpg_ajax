<?php
require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Personagem.php");

ini_set('display errors', 1);
error_reporting(E_ALL);

class PersonagemDao
{
    private ?PDO $conn;

    public function __construct()
    {
        $this->conn = Connection::getConnection(); 
    }
    public function list()
    {
        try {
            $sql = "SELECT p.*, 
                    r.nome as nome_raca,
                    r.carater,
                    r.bonus as bonus_raca
                FROM `Personagem` as p
                JOIN `Raca`  r ON (r.id = p.id_raca)
                ORDER BY  p.nome, nome_raca";

            $conn = Connection::getConnection();
            $stm = $this->conn->prepare($sql);
            $stm->execute();
            $dados = $stm->fetchAll();
            return !empty($this->map($dados)) ? $this->map($dados) : null;
        } catch (PDOException $e) {
            $erro = "Erro ao listar dados de personagem!";
            if (AMB_DEV)
                $erro .= "<br>" . $e->getMessage();

            return $erro;
        }
    }

    public function findById(int $id)
    {
        $sql = "SELECT p.*, 
                    r.nome as nome_raca,
                    r.carater,
                    r.bonus as bonus_raca
                FROM `Personagem` as p
                JOIN `Raca`  r ON (r.id = p.id_raca)
                WHERE p.id = :id";
        $conn = Connection::getConnection();
        $stm = $conn->prepare($sql);
        $stm->bindValue(":id", $id);
        $stm->execute();

        $dados = $stm->fetchAll();
        return !empty($this->map($dados)) ? $this->map($dados) : null;
    }


    public function insert(Personagem $perso)
    {
        try {
            $sql = "INSERT INTO `Personagem`(nome,forca,agilidade,mental,genero,id_raca)
                    VALUES(:nome, :forca, :agilidade, :mental, :genero, :id_raca)";

            $conn = Connection::getConnection();
            $stm = $conn->prepare($sql);
            $stm->bindValue(":nome", $perso->getNome());
            $stm->bindValue(":forca", $perso->getForca());
            $stm->bindValue(":agilidade", $perso->getAgilidade());
            $stm->bindValue(":mental", $perso->getMental());
            $stm->bindValue(":genero", $perso->getGenero());
            $stm->bindValue(":id_raca", $perso->getRaca()->getId());
            $stm->execute();
            return "";
        } catch (PDOException $e) {
            $erro = "Erro ao inserir dados de personagem!";
            if (AMB_DEV)
                $erro .= "<br>" . $e->getMessage();

            return $erro;
        }
    }

    public function update(Personagem $perso)
    {
        try {
            $sql = "UPDATE `Personagem` 
                        SET nome = :nome, forca = :forca,
                        agilidade = :agilidade, mental  = :mental,
                        genero = :genero, id_raca = :id_raca
                        WHERE id = :id";

            $conn = Connection::getConnection();
            $stm = $conn->prepare($sql);
            $stm->bindValue(":nome", $perso->getNome());
            $stm->bindValue(":forca", $perso->getForca());
            $stm->bindValue(":agilidade", $perso->getAgilidade());
            $stm->bindValue(":mental",$perso->getMental());
            $stm->bindValue(":genero", $perso->getGenero());
            $stm->bindValue(":id_raca", $perso->getRaca()->getId());
            $stm->bindValue(":id", $perso->getId());

            $stm->execute();
            return "";
        } catch (PDOException $e) {
            $erro = "Erro ao atualizar o aluno. Tente novamente.";
            if (AMB_DEV)
                $erro .= "<br>" . $e->getMessage();
            return $erro;
        }
    }




    public function delete(int $id)
    {
        try {
            $sql = "DELETE FROM `Personagem`  WHERE id = :id";

            $conn = Connection::getConnection();
            $stm = $conn->prepare($sql);
            $stm->execute([":id" => $id]);
            return "";
        } catch (PDOException $e) {
            $erro = "Erro ao inserir dados de personagem!";
            if (AMB_DEV)
                $erro .= "<br>" . $e->getMessage();

            return $erro;
        }
    }



    private function map(array $dados)
    {
        $objetos = [];

        foreach ($dados as $d) {
            $perso = new Personagem();

            $perso->setId($d["id"])
                ->setNome($d["nome"])
                ->setForca($d["forca"])
                ->setAgilidade($d["agilidade"])
                ->setMental($d["mental"])
                ->setGenero($d["genero"]);

            $raca = new Raca();

            $raca->setNome($d["nome_raca"])
                ->setBonus($d["bonus_raca"])
                ->setCarater($d["carater"]);

            $perso->setRaca($raca);

            array_push($objetos, $perso);
        }

        return $objetos;
    }
}

