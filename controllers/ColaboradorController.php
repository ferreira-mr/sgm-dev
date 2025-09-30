<?php
require_once __DIR__ . '/../config/conexao.php';

class ColaboradorController {
    private $conexao;

    public function __construct($conexao) {
        $this->conexao = $conexao;
    }

    // LISTAR (READ)
    public function listar() {
        $sql = "SELECT * FROM colaboradores";
        return $this->conexao->query($sql)->fetchAll();
    }

    // CRIAR (CREATE)
    public function criar($nome, $nif, $email, $senha) {
        $sql = "INSERT INTO colaboradores (nome, nif, email, senha) VALUES (?, ?, ?, ?)";
        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute([$nome, $nif, $email, password_hash($senha, PASSWORD_DEFAULT)]);
    }

    // BUSCAR UM (READ)
    public function buscar($id) {
        $sql = "SELECT * FROM colaboradores WHERE id = ?";
        $stmt = $this->conexao->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // ATUALIZAR (UPDATE)
    public function atualizar($id, $nome, $nif, $email, $senha = null) {
        if (empty($senha)) {
            $sql = "UPDATE colaboradores SET nome = ?, nif = ?, email = ? WHERE id = ?";
            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([$nome, $nif, $email, $id]);
        } else {
            $sql = "UPDATE colaboradores SET nome = ?, nif = ?, email = ?, senha = ? WHERE id = ?";
            $stmt = $this->conexao->prepare($sql);
            return $stmt->execute([$nome, $nif, $email, password_hash($senha, PASSWORD_DEFAULT), $id]);
        }
    }

    // DELETAR (DELETE)
    public function deletar($id) {
        $sql = "DELETE FROM colaboradores WHERE id = ?";
        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>