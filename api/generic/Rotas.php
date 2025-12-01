<?php
namespace Generic;

class Rotas {

    public function processar() {

        $method = $_SERVER['REQUEST_METHOD'];

        $pathInfo = $_SERVER['REQUEST_URI'];
        $path = parse_url($pathInfo, PHP_URL_PATH);

        $segments = array_values(array_filter(explode('/', $path)));

        $validEntities = [
            'login', 'doador', 'doadores',
            'instituicao', 'instituicoes',
            'doacao', 'doacoes'
        ];

        $entity = null;
        $index = null;

        foreach ($segments as $i => $seg) {
            $segLower = strtolower($seg);
            if (in_array($segLower, $validEntities)) {
                $entity = $segLower;
                $index = $i;
                break;
            }
        }

        if (!$entity) {
            Retorno::error('Recurso não encontrado', 404);
        }

        $id = $segments[$index + 1] ?? null;

        $map = [
            'login'        => 'Controller\\Auth',

            'doador'       => 'Controller\\Doador',
            'doadores'     => 'Controller\\Doador',

            'instituicao'  => 'Controller\\Instituicao',
            'instituicoes' => 'Controller\\Instituicao',

            'doacao'       => 'Controller\\Doacao',
            'doacoes'      => 'Controller\\Doacao',
        ];

        if (!isset($map[$entity])) {
            Retorno::error("Recurso não encontrado: $entity", 404);
        }

        if ($method === 'GET' && !$id)       $acao = Acao::LIST;
        elseif ($method === 'GET')           $acao = Acao::GET;
        elseif ($method === 'POST')          $acao = Acao::CREATE;
        elseif ($method === 'PUT')           $acao = Acao::UPDATE;
        elseif ($method === 'DELETE')        $acao = Acao::DELETE;
        else Retorno::error("Método não suportado", 405);

        if ($entity !== 'login') {
            $payload = AuthMiddleware::proteger();
            $_REQUEST['auth'] = $payload;
        }

        $controllerClass = $map[$entity];
        $endpoint = new Endpoint($controllerClass);
        $endpoint->run($acao, $id);
    }
}
