<?php
// conexao.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'db.ujrypxtpdimeruobirhn.supabase.co';
$port = '5432';
$dbname = 'postgres';
$user = 'postgres';
$password = 'ProjetoAper';

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    $e->getMessage();
}
