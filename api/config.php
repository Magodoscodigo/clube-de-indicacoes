<?php
$host = 'localhost';
$db   = 'indicacoes_sistema';
$user = 'indica';
$pass = '12345690';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}session_start();
?>