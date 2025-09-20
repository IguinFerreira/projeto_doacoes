<?php
require_once __DIR__ . '/../service/InstituicaoService.php';

class InstituicaoController {
    private $service;

    public function __construct() {
        $this->service = new InstituicaoService();
    }

    public function listar() {
        $instituicoes = $this->service->listar();
        require __DIR__ . '/../public/instituicao/listar.php';
    }

    public function criar() {
        $erro = '';
        $instituicao = [];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../public/instituicao/form.php';
            return;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!$nome || !$email) {
            $erro = "Nome e email são obrigatórios.";
            require __DIR__ . '/../public/instituicao/form.php';
            return;
        }

        $this->service->inserir(['nome' => $nome, 'email' => $email]);

        header("Location: index.php?controller=Instituicao&action=listar");
        exit;
    }

    public function editar($id) {
        $erro = '';
        $instituicao = $this->service->buscarPorId($id);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../public/instituicao/form.php';
            return;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!$nome || !$email) {
            $erro = "Nome e email são obrigatórios.";
            require __DIR__ . '/../public/instituicao/form.php';
            return;
        }

        $this->service->atualizar($id, ['nome' => $nome, 'email' => $email]);

        header("Location: index.php?controller=Instituicao&action=listar");
        exit;
    }

    public function deletar($id) {
        $this->service->deletar($id);
        header("Location: index.php?controller=Instituicao&action=listar");
        exit;
    }
}
