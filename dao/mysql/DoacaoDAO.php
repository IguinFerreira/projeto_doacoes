<?php
require_once __DIR__ . '/../../generic/MysqlFactory.php';

class DoacaoDAO {
    private $factory;

    public function __construct() {
        $this->factory = new MysqlFactory();
    }

    public function listar() {
        $sql = "SELECT d.id, d.descricao, d.quantidade, d.data_doacao, 
                       doadores.nome AS doador, instituicoes.nome AS instituicao
                FROM doacoes d
                JOIN doadores ON d.doador_id = doadores.id
                JOIN instituicoes ON d.instituicao_id = instituicoes.id
                ORDER BY d.id DESC";
        return $this->factory->banco->executar($sql)->fetchAll();
    }

    public function buscarPorId($id) {
        $sql = "SELECT id, descricao, quantidade, data_doacao, doador_id, instituicao_id FROM doacoes WHERE id = ?";
        return $this->factory->banco->executar($sql, [$id])->fetch();
    }

    public function inserir($dados) {
        $sql = "INSERT INTO doacoes (descricao, quantidade, data_doacao, doador_id, instituicao_id)
                VALUES (?, ?, ?, ?, ?)";
        $this->factory->banco->executar($sql, [
            $dados['descricao'], $dados['quantidade'], $dados['data_doacao'], $dados['doador_id'], $dados['instituicao_id']
        ]);
        return $this->factory->banco->executar("SELECT LAST_INSERT_ID()")->fetchColumn();
    }

    public function atualizar($id, $dados) {
        $sql = "UPDATE doacoes SET descricao = ?, quantidade = ?, data_doacao = ?, doador_id = ?, instituicao_id = ? WHERE id = ?";
        return $this->factory->banco->executar($sql, [
            $dados['descricao'], $dados['quantidade'], $dados['data_doacao'], $dados['doador_id'], $dados['instituicao_id'], $id
        ]);
    }

    public function deletar($id) {
        $sql = "DELETE FROM doacoes WHERE id = ?";
        return $this->factory->banco->executar($sql, [$id]);
    }
}
