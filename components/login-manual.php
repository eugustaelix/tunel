<?php
session_start();
require 'conexao.php';

header('Content-Type: application/json');

$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (empty($email) || empty($senha)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email e senha são obrigatórios']);
    exit();
}

try {
    // Busca usuário pelo email
    $stmt = $pdo->prepare("SELECT id, senha_hash, name, avatar_url FROM profiles WHERE email = ? AND provider = 'email'");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Email ou senha inválidos']);
        exit();
    }

    // Faz login
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['name'];
    $_SESSION['usuario_email'] = $email;
    $_SESSION['usuario_foto'] = $usuario['avatar_url'];

    echo json_encode([
        'success' => true,
        'user_id' => $usuario['id'],
        'name' => $usuario['name'],
        'email' => $email
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro no servidor']);
}
?>