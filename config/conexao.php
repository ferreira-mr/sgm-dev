<?php

$host = 'localhost';
$dbname = 'sgm_dev';
$username = 'root';
$password = '';

$conexao = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

?>