<?php
class Colaborador {
    private $conn;
    private $table_name = "colaboradores";

    public $id;
    public $nome;
    public $nif;
    public $email;
    public $senha;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar colaborador
    function create() {
        $query = "INSERT INTO " . $this->table_name . " SET nome=:nome, nif=:nif, email=:email, senha=:senha";
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->nome=htmlspecialchars(strip_tags($this->nome));
        $this->nif=htmlspecialchars(strip_tags($this->nif));
        $this->email=htmlspecialchars(strip_tags($this->email));
        
        // Hash da senha
        $this->senha = password_hash($this->senha, PASSWORD_BCRYPT);

        // Bind
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":nif", $this->nif);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":senha", $this->senha);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Ler todos os colaboradores
    function read() {
        $query = "SELECT id, nome, nif, email FROM " . $this->table_name . " ORDER BY nome ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Ler um colaborador pelo ID
    function readOne() {
        $query = "SELECT nome, nif, email FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->nome = $row['nome'];
            $this->nif = $row['nif'];
            $this->email = $row['email'];
        }
    }

    // Atualizar colaborador
    function update() {
        $query = "UPDATE " . $this->table_name . " SET nome = :nome, nif = :nif, email = :email";
        
        // Adiciona a atualização da senha apenas se ela for fornecida
        if (!empty($this->senha)) {
            $query .= ", senha = :senha";
        }
        
        $query .= " WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->nome=htmlspecialchars(strip_tags($this->nome));
        $this->nif=htmlspecialchars(strip_tags($this->nif));
        $this->email=htmlspecialchars(strip_tags($this->email));
        $this->id=htmlspecialchars(strip_tags($this->id));

        // Bind
        $stmt->bindParam(':nome', $this->nome);
        $stmt->bindParam(':nif', $this->nif);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id);

        // Hash e bind da nova senha, se fornecida
        if (!empty($this->senha)) {
            $this->senha = password_hash($this->senha, PASSWORD_BCRYPT);
            $stmt->bindParam(':senha', $this->senha);
        }

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Deletar colaborador
    function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id=htmlspecialchars(strip_tags($this->id));

        // Bind
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>