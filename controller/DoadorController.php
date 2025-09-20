<?php
require_once __DIR__ . '/../service/DoadorService.php';

class DoadorController {
    private $service;

    public function __construct() {
        $this->service = new DoadorService();
    }

    public function listar() {
        $doadores = $this->service->listar();
        require __DIR__ . '/../public/doador/listar.php';
    }

    public function criar() {
        $erro = '';
        $doador = [];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../public/doador/form.php';
            return;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!$nome || !$email) {
            $erro = "Nome e email são obrigatórios.";
            require __DIR__ . '/../public/doador/form.php';
            return;
        }

        $this->service->inserir(['nome' => $nome, 'email' => $email]);

        header("Location: index.php?controller=Doador&action=listar");
        exit;
    }

    public function editar($id) {
        $erro = '';
        $doador = $this->service->buscarPorId($id);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../public/doador/form.php';
            return;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (!$nome || !$email) {
            $erro = "Nome e email são obrigatórios.";
            require __DIR__ . '/../public/doador/form.php';
            return;
        }

        $this->service->atualizar($id, ['nome' => $nome, 'email' => $email]);

        header("Location: index.php?controller=Doador&action=listar");
        exit;
    }

    public function deletar($id) {
        $this->service->deletar($id);
        header("Location: index.php?controller=Doador&action=listar");
        exit;
    }
}
