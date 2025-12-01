<?php
namespace DAO;

use Generic\MysqlFactory;
use PDO;

class DoacaoDAO {
    private $pdo;

    public function __construct() {
        $this->pdo = MysqlFactory::getConnection();
    }

    public function findAll() {
        try {
            $stmt = $this->pdo->query(
                'SELECT id, descricao, quantidade, data_doacao, doador_id, instituicao_id FROM doacoes'
            );

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao listar doações');
        }
    }

    public function findAllWithRelations() {
        try {
            $sql = 'SELECT d.id, d.descricao, d.quantidade, d.data_doacao, 
                           d.doador_id, doadores.nome AS doador_nome, 
                           d.instituicao_id, instituicoes.nome AS instituicao_nome
                    FROM doacoes d
                    LEFT JOIN doadores ON d.doador_id = doadores.id
                    LEFT JOIN instituicoes ON d.instituicao_id = instituicoes.id
                    ORDER BY d.data_doacao DESC';

            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao listar doações com relações');
        }
    }

    public function findById($id) {
        try {
            $stmt = $this->pdo->prepare(
                'SELECT id, descricao, quantidade, data_doacao, doador_id, instituicao_id 
                 FROM doacoes WHERE id = :id'
            );

            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao buscar doação');
        }
    }

    public function insert($data) {
        try {
            $sql = 'INSERT INTO doacoes 
                        (descricao, quantidade, data_doacao, doador_id, instituicao_id)
                    VALUES 
                        (:descricao, :quantidade, :data_doacao, :doador_id, :instituicao_id)';

            $stmt = $this->pdo->prepare($sql);

            $ok = $stmt->execute([
                ':descricao' => $data['descricao'],
                ':quantidade' => $data['quantidade'],
                ':data_doacao' => $data['data_doacao'],
                ':doador_id' => $data['doador_id'],
                ':instituicao_id' => $data['instituicao_id']
            ]);

            if ($ok) {
                return (int)$this->pdo->lastInsertId();
            }

            return false;

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao inserir doação');
        }
    }

    public function update($id, $data) {
        try {
            $sql = 'UPDATE doacoes 
                    SET descricao = :descricao, 
                        quantidade = :quantidade, 
                        data_doacao = :data_doacao, 
                        doador_id = :doador_id, 
                        instituicao_id = :instituicao_id
                    WHERE id = :id';

            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute([
                ':descricao' => $data['descricao'],
                ':quantidade' => $data['quantidade'],
                ':data_doacao' => $data['data_doacao'],
                ':doador_id' => $data['doador_id'],
                ':instituicao_id' => $data['instituicao_id'],
                ':id' => $id
            ]);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao atualizar doação');
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM doacoes WHERE id = :id');
            return $stmt->execute([':id' => $id]);

        } catch (\Exception $e) {
            error_log($e->getMessage());
            throw new \Exception('Erro ao excluir doação');
        }
    }
}
