<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../controllers/ColaboradorController.php';

$controller = new ColaboradorController($conexao);


$id = $_GET['id'];
$data = json_decode(file_get_contents('php://input'), true);
$senha = $data['senha'] ?? null;

$ok = $controller->atualizar($id, $data['nome'], $data['nif'], $data['email'], $senha);
if ($ok) echo json_encode(['success' => true]); else { http_response_code(500); echo json_encode(['error' => 'Erro ao atualizar']); }

?>
