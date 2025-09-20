<?php
require_once __DIR__ . '/../service/DoacaoService.php';
require_once __DIR__ . '/../service/DoadorService.php';
require_once __DIR__ . '/../service/InstituicaoService.php';

class DoacaoController {
    private $service;
    private $doadorService;
    private $instituicaoService;

    public function __construct() {
        $this->service = new DoacaoService();
        $this->doadorService = new DoadorService();
        $this->instituicaoService = new InstituicaoService();
    }

    public function listar() {
        $doacoes = $this->service->listar();
        require __DIR__ . '/../public/doacao/listar.php';
    }

    public function criar() {
        $erro = '';
        $doadores = $this->doadorService->listar();
        $instituicoes = $this->instituicaoService->listar();
        $doacao = [];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../public/doacao/form.php';
            return;
        }

        $descricao = trim($_POST['descricao'] ?? '');
        $quantidade = trim($_POST['quantidade'] ?? '');
        $data_doacao = trim($_POST['data_doacao'] ?? '');
        $doador_id = $_POST['doador_id'] ?? '';
        $instituicao_id = $_POST['instituicao_id'] ?? '';

        if (!$descricao || !$quantidade || !$data_doacao || !$doador_id || !$instituicao_id) {
            $erro = "Todos os campos são obrigatórios.";
            require __DIR__ . '/../public/doacao/form.php';
            return;
        }

        $this->service->inserir([
            'descricao' => $descricao,
            'quantidade' => $quantidade,
            'data_doacao' => $data_doacao,
            'doador_id' => $doador_id,
            'instituicao_id' => $instituicao_id
        ]);

        header("Location: index.php?controller=Doacao&action=listar");
        exit;
    }

    public function editar($id) {
        $erro = '';
        $doacao = $this->service->buscarPorId($id);
        $doadores = $this->doadorService->listar();
        $instituicoes = $this->instituicaoService->listar();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../public/doacao/form.php';
            return;
        }

        $descricao = trim($_POST['descricao'] ?? '');
        $quantidade = trim($_POST['quantidade'] ?? '');
        $data_doacao = trim($_POST['data_doacao'] ?? '');
        $doador_id = $_POST['doador_id'] ?? '';
        $instituicao_id = $_POST['instituicao_id'] ?? '';

        if (!$descricao || !$quantidade || !$data_doacao || !$doador_id || !$instituicao_id) {
            $erro = "Todos os campos são obrigatórios.";
            require __DIR__ . '/../public/doacao/form.php';
            return;
        }

        $this->service->atualizar($id, [
            'descricao' => $descricao,
            'quantidade' => $quantidade,
            'data_doacao' => $data_doacao,
            'doador_id' => $doador_id,
            'instituicao_id' => $instituicao_id
        ]);

        header("Location: index.php?controller=Doacao&action=listar");
        exit;
    }

    public function deletar($id) {
        $this->service->deletar($id);
        header("Location: index.php?controller=Doacao&action=listar");
        exit;
    }
}
