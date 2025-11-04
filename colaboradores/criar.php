<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../controllers/ColaboradorController.php';

$controller = new ColaboradorController($conexao);


$data = json_decode(file_get_contents('php://input'), true);

$ok = $controller->criar($data['nome'], $data['nif'], $data['email'], $data['senha']);

if ($ok) { http_response_code(201); echo json_encode(['success' => true]); }
else { http_response_code(500); echo json_encode(['error' => 'Erro ao criar colaborador']); }

?>
