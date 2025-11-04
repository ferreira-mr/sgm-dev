<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../controllers/ColaboradorController.php';

$controller = new ColaboradorController($conexao);


$id = $_GET['id'];
$item = $controller->buscar($id);

echo json_encode($item);

?>
