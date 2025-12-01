<?php
namespace DAO;

use Generic\MysqlFactory;
use PDO;

class DoadorDAO {
    private $pdo;

    public function __construct() {
        $this->pdo = MysqlFactory::getConnection();
    }

    public function findAll() {
        try {
            $stmt = $this->pdo->query(
                'SELECT id, nome, telefone, email FROM doadores'
            );
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao listar doadores');
        }
    }

    public function findById($id) {
        try {
            $stmt = $this->pdo->prepare(
                'SELECT id, nome, telefone, email 
                 FROM doadores 
                 WHERE id = :id'
            );

            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao buscar doador');
        }
    }

    public function insert($data) {
        try {
            $sql = 'INSERT INTO doadores (nome, telefone, email) 
                    VALUES (:nome, :telefone, :email)';

            $stmt = $this->pdo->prepare($sql);

            $ok = $stmt->execute([
                ':nome'     => $data['nome'],
                ':telefone' => $data['telefone'],
                ':email'    => $data['email']
            ]);

            if ($ok) {
                return (int)$this->pdo->lastInsertId();
            }

            return false;

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao inserir doador');
        }
    }

    public function update($id, $data) {
        try {
            $sql = 'UPDATE doadores 
                    SET nome = :nome, telefone = :telefone, email = :email 
                    WHERE id = :id';

            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute([
                ':nome'     => $data['nome'],
                ':telefone' => $data['telefone'],
                ':email'    => $data['email'],
                ':id'       => $id
            ]);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao atualizar doador');
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare(
                'DELETE FROM doadores WHERE id = :id'
            );

            return $stmt->execute([':id' => $id]);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao excluir doador');
        }
    }
}
