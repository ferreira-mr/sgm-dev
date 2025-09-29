<?php
// Página simples para deletar um colaborador (didática, sem validações)
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Colaborador.php';

$database = new Database();
$db = $database->getConnection();
$colaborador = new Colaborador($db);

if (isset($_GET['id'])) {
    $colaborador->id = $_GET['id'];
    if ($colaborador->delete()) {
        header('Location: index.php?status=deleted');
        exit;
    }
}

header('Location: index.php?status=error');
exit;
