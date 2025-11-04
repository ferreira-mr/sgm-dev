<?php
// API simples para "colaboradores" - substitui as views para exemplo didático
// Endpoints:
// GET    /colaboradores          -> lista todos
// GET    /colaboradores/{id}     -> busca por id
// POST   /colaboradores          -> cria (json: nome,nif,email,senha)
// PUT    /colaboradores/{id}     -> atualiza (json: nome,nif,email[,senha])
// DELETE /colaboradores/{id}     -> deleta

require_once __DIR__ . '/config/conexao.php';
require_once __DIR__ . '/controllers/ColaboradorController.php';

header('Content-Type: application/json; charset=utf-8');

$controller = new ColaboradorController($conexao);
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Calcula o path relativo ao script (suporta ser instalado em subdiretório)
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$path = '/' . trim(substr($uri, strlen($base)), '/');
$segments = array_values(array_filter(explode('/', $path)));

// rota raiz -> info básica
if (count($segments) === 0 || $segments[0] === '') {
    echo json_encode(['message' => 'API SGM - endpoints: /colaboradores']);
    exit;
}

if ($segments[0] !== 'colaboradores') {
    http_response_code(404);
    echo json_encode(['error' => 'Not Found']);
    exit;
}

$id = isset($segments[1]) && $segments[1] !== '' ? $segments[1] : null;

switch ($method) {
    case 'GET':
        if ($id === null) {
            echo json_encode($controller->listar());
        } else {
            $item = $controller->buscar($id);
            if ($item) echo json_encode($item);
            else { http_response_code(404); echo json_encode(['error' => 'Not found']); }
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data) || !isset($data['nome'], $data['nif'], $data['email'], $data['senha'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Corpo JSON inválido ou campos faltando (nome,nif,email,senha)']);
            break;
        }
        $ok = $controller->criar($data['nome'], $data['nif'], $data['email'], $data['senha']);
        if ($ok) { http_response_code(201); echo json_encode(['success' => true]); }
        else { http_response_code(500); echo json_encode(['error' => 'Erro ao criar colaborador']); }
        break;

    case 'PUT':
    case 'PATCH':
        if ($id === null) { http_response_code(400); echo json_encode(['error' => 'ID requerido na URL']); break; }
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data) || !isset($data['nome'], $data['nif'], $data['email'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Corpo JSON inválido ou campos faltando (nome,nif,email)']);
            break;
        }
        $senha = isset($data['senha']) && $data['senha'] !== '' ? $data['senha'] : null;
        $ok = $controller->atualizar($id, $data['nome'], $data['nif'], $data['email'], $senha);
        if ($ok) echo json_encode(['success' => true]); else { http_response_code(500); echo json_encode(['error' => 'Erro ao atualizar']); }
        break;

    case 'DELETE':
        if ($id === null) { http_response_code(400); echo json_encode(['error' => 'ID requerido na URL']); break; }
        $ok = $controller->deletar($id);
        if ($ok) echo json_encode(['success' => true]); else { http_response_code(500); echo json_encode(['error' => 'Erro ao deletar']); }
        break;

    default:
        http_response_code(405);
        header('Allow: GET, POST, PUT, DELETE');
        echo json_encode(['error' => 'Method not allowed']);
}

?>