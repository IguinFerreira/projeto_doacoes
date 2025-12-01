<?php
namespace Service;

use DAO\DoacaoDAO;
use DAO\DoadorDAO;
use DAO\InstituicaoDAO;

class DoacaoService {
    private $dao;
    private $doadorDao;
    private $instituicaoDao;

    public function __construct() {
        $this->dao = new DoacaoDAO();
        $this->doadorDao = new DoadorDAO();
        $this->instituicaoDao = new InstituicaoDAO();
    }

    public function listar() {
        try {
            return [
                'success' => true,
                'data' => $this->dao->findAllWithRelations()
            ];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao listar doações'
            ];
        }
    }

    public function buscar($id) {
        try {
            $obj = $this->dao->findById($id);

            if (!$obj) {
                return ['success' => false, 'message' => 'Doação não encontrada'];
            }

            return ['success' => true, 'data' => $obj];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao buscar doação'
            ];
        }
    }

    public function inserir($data) {
        try {
            $errors = [];

            if (empty($data['descricao'])) {
                $errors['descricao'] = 'Descrição é obrigatória';
            }

            if (!isset($data['quantidade']) || !is_numeric($data['quantidade'])) {
                $errors['quantidade'] = 'Quantidade inválida';
            }

            if (empty($data['data_doacao'])) {
                $errors['data_doacao'] = 'Data da doação é obrigatória';
            }

            if (empty($data['doador_id']) || !$this->doadorDao->findById((int)$data['doador_id'])) {
                $errors['doador_id'] = 'Doador inválido';
            }

            if (empty($data['instituicao_id']) || !$this->instituicaoDao->findById((int)$data['instituicao_id'])) {
                $errors['instituicao_id'] = 'Instituição inválida';
            }

            if (!empty($errors)) {
                return [
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ];
            }

            $insertId = $this->dao->insert([
                'descricao' => $data['descricao'],
                'quantidade' => (int)$data['quantidade'],
                'data_doacao' => $data['data_doacao'],
                'doador_id' => (int)$data['doador_id'],
                'instituicao_id' => (int)$data['instituicao_id'],
            ]);

            if ($insertId) {
                $obj = $this->dao->findById($insertId);
                return ['success' => true, 'data' => $obj];
            }

            return ['success' => false, 'message' => 'Erro ao inserir doação'];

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
                return ['success' => false, 'message' => 'Doação não encontrada'];
            }

            $errors = [];

            if (isset($data['doador_id']) && !$this->doadorDao->findById((int)$data['doador_id'])) {
                $errors['doador_id'] = 'Doador inválido';
            }

            if (isset($data['instituicao_id']) && !$this->instituicaoDao->findById((int)$data['instituicao_id'])) {
                $errors['instituicao_id'] = 'Instituição inválida';
            }

            if (!empty($errors)) {
                return [
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ];
            }

            $ok = $this->dao->update($id, [
                'descricao' => $data['descricao'] ?? $exists['descricao'],
                'quantidade' => isset($data['quantidade']) ? (int)$data['quantidade'] : $exists['quantidade'],
                'data_doacao' => $data['data_doacao'] ?? $exists['data_doacao'],
                'doador_id' => isset($data['doador_id']) ? (int)$data['doador_id'] : $exists['doador_id'],
                'instituicao_id' => isset($data['instituicao_id']) ? (int)$data['instituicao_id'] : $exists['instituicao_id'],
            ]);

            if ($ok) {
                $obj = $this->dao->findById($id);
                return ['success' => true, 'data' => $obj];
            }

            return ['success' => false, 'message' => 'Erro ao atualizar doação'];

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
                return ['success' => false, 'message' => 'Doação não encontrada'];
            }

            $ok = $this->dao->delete($id);

            if ($ok) {
                return ['success' => true];
            }

            return ['success' => false, 'message' => 'Erro ao deletar doação'];

        } catch (\Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro ao processar requisição'
            ];
        }
    }
}
