<?php
// Roteador Simplificado para fins didáticos

// 1. Incluímos o único controlador que nossa aplicação usará.
require_once 'controllers/ColaboradorController.php';

// 2. Pegamos a 'ação' da URL. Se nenhuma for passada, a ação padrão será 'index'.
// Exemplos de URL:
// - index.php?action=index  (Listar todos)
// - index.php?action=create (Mostrar formulário de criação)
// - index.php?action=delete&id=5 (Deletar o colaborador com id 5)
$action = $_GET['action'] ?? 'index';

// 3. Criamos uma instância do nosso controlador.
$controller = new ColaboradorController();

// 4. Usamos um switch para decidir qual método do controlador chamar com base na ação.
// Esta é uma forma muito explícita e fácil para iniciantes entenderem o fluxo.
switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'show':
        $controller->show();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        // Se a ação não for reconhecida, mostramos uma mensagem de erro clara.
        echo "<h1>Erro 404: Página não encontrada</h1>";
        echo "<p>A ação solicitada '{$action}' não existe.</p>";
        break;
}
?>