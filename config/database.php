<?php
// config/database.php - Configuração do banco de dados

define('DB_HOST', 'localhost');
define('DB_NAME', 'meu_projeto_base');
define('DB_USER', 'root');
define('DB_PASS', '');

// Função para conectar ao banco
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}