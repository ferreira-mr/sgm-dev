<?php
require_once __DIR__ . '/../config/conexao.php';

// LISTAR (READ)
function listarColaboradores() {
    global $conexao;
    $sql = "SELECT * FROM colaboradores";
    return $conexao->query($sql)->fetchAll();
}

// CRIAR (CREATE)
function criarColaborador($nome, $nif, $email, $senha) {
    global $conexao;
    $sql = "INSERT INTO colaboradores (nome, nif, email, senha) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    return $stmt->execute([$nome, $nif, $email, password_hash($senha, PASSWORD_DEFAULT)]);
}

// BUSCAR UM (READ)
function buscarColaborador($id) {
    global $conexao;
    $sql = "SELECT * FROM colaboradores WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// ATUALIZAR (UPDATE)
function atualizarColaborador($id, $nome, $nif, $email, $senha = null) {
    global $conexao;
    // Se não foi enviada senha, atualiza apenas os outros campos
    if (empty($senha)) {
        $sql = "UPDATE colaboradores SET nome = ?, nif = ?, email = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        return $stmt->execute([$nome, $nif, $email, $id]);
    } else {
        $sql = "UPDATE colaboradores SET nome = ?, nif = ?, email = ?, senha = ? WHERE id = ?";
        $stmt = $conexao->prepare($sql);
        return $stmt->execute([$nome, $nif, $email, password_hash($senha, PASSWORD_DEFAULT), $id]);
    }
}

// DELETAR (DELETE)
function deletarColaborador($id) {
    global $conexao;
    $sql = "DELETE FROM colaboradores WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    return $stmt->execute([$id]);
}
?>