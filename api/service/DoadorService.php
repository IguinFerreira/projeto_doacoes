<?php
namespace Service;

use DAO\DoadorDAO;

class DoadorService {
    private $dao;

    public function __construct() {
        $this->dao = new DoadorDAO();
    }

    public function listar() {
        try {
            return [
                'success' => true,
                'data' => $this->dao->findAll()
            ];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao listar doadores'
            ];
        }
    }

    public function buscar($id) {
        try {
            $obj = $this->dao->findById($id);

            if (!$obj) {
                return [
                    'success' => false,
                    'message' => 'Doador não encontrado'
                ];
            }

            return [
                'success' => true,
                'data' => $obj
            ];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao buscar doador'
            ];
        }
    }

    public function inserir($data) {
        try {
            $errors = [];

            if (empty($data['nome'])) {
                $errors['nome'] = 'Nome é obrigatório';
            }

            if (!empty($data['email']) &&
                !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Email inválido';
            }

            if (!empty($errors)) {
                return [
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ];
            }

            $insertId = $this->dao->insert([
                'nome' => $data['nome'] ?? null,
                'telefone' => $data['telefone'] ?? null,
                'email' => $data['email'] ?? null,
            ]);

            if ($insertId) {
                $obj = $this->dao->findById($insertId);
                return [
                    'success' => true,
                    'data' => $obj
                ];
            }

            return [
                'success' => false,
                'message' => 'Erro ao inserir doador'
            ];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao processar requisição'
            ];
        }
    }

    public function atualizar($id, $data) {
        try {
            $exists = $this->dao->findById($id);

            if (!$exists) {
                return [
                    'success' => false,
                    'message' => 'Doador não encontrado'
                ];
            }

            $errors = [];

            if (isset($data['email']) &&
                !empty($data['email']) &&
                !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {

                $errors['email'] = 'Email inválido';
            }

            if (!empty($errors)) {
                return [
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ];
            }

            $ok = $this->dao->update($id, [
                'nome' => $data['nome'] ?? $exists['nome'],
                'telefone' => $data['telefone'] ?? $exists['telefone'],
                'email' => $data['email'] ?? $exists['email'],
            ]);

            if ($ok) {
                $obj = $this->dao->findById($id);
                return [
                    'success' => true,
                    'data' => $obj
                ];
            }

            return [
                'success' => false,
                'message' => 'Erro ao atualizar doador'
            ];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao processar requisição'
            ];
        }
    }

    public function deletar($id) {
        try {
            $exists = $this->dao->findById($id);

            if (!$exists) {
                return [
                    'success' => false,
                    'message' => 'Doador não encontrado'
                ];
            }

            $ok = $this->dao->delete($id);

            if ($ok) {
                return ['success' => true];
            }

            return [
                'success' => false,
                'message' => 'Erro ao deletar doador'
            ];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao processar requisição'
            ];
        }
    }
}
