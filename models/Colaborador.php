<?php
// Placeholder didático: implemente as operações de CRUD aqui.
// Os alunos devem recriar os métodos: __construct($db), create(), read(), readOne(), update(), delete().

class Colaborador {
    // Exemplo de atributos públicos que os alunos devem usar
    public $id;
    public $nome;
    public $nif;
    public $email;
    public $senha;

    public function __construct($db = null) {
        // Recebe a conexão PDO (implementar)
    }

    public function create() {
        // Implementar inserção no banco
        return false;
    }

    public function read() {
        // Implementar leitura de todos os registros
        return [];
    }

    public function readOne() {
        // Implementar leitura de um registro por id
    }

    public function update() {
        // Implementar atualização
        return false;
    }

    public function delete() {
        // Implementar remoção
        return false;
    }
}

?>