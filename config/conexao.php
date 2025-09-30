<?php
// Configurações do banco de dados
$host = 'localhost';
$dbname = 'sgm_dev';
$username = 'root';
$password = '';

try {
    // Cria a conexão com o banco de dados
    $conexao = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Configura o PDO para lançar exceções em caso de erros
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configura o charset para UTF-8
    $conexao->exec("set names utf8");
} catch(PDOException $e) {
    // Em caso de erro, mostra a mensagem e encerra a aplicação
    die("Erro na conexão: " . $e->getMessage());
}
?>