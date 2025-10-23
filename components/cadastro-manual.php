<?php
session_start();
require 'conexao.php';

header('Content-Type: application/json');

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if (empty($nome) || empty($email) || empty($senha)) {
    http_response_code(400);
    echo json_encode(['error' => 'Todos os campos são obrigatórios']);
    exit();
}

try {
    // Verifica se email já existe
    $stmt = $pdo->prepare("SELECT id FROM profiles WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['error' => 'Email já cadastrado']);
        exit();
    }

    // Cria novo usuário
    $user_id = gen_random_uuid();
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $username = 'user' . substr(md5($email . microtime(true)), 0, 8);

    $stmt = $pdo->prepare("
        INSERT INTO profiles (id, email, senha_hash, name, username, provider, avatar_url) 
        VALUES (?, ?, ?, ?, ?, 'email', NULL)  -- MODIFICADO: avatar_url = NULL
    ");
    
    $stmt->execute([$user_id, $email, $senha_hash, $nome, $username]);

    // Faz login automático
    $_SESSION['usuario_id'] = $user_id;
    $_SESSION['usuario_nome'] = $nome;
    $_SESSION['usuario_email'] = $email;
    $_SESSION['usuario_foto'] = null;  // MODIFICADO: foto = null

    echo json_encode([
        'success' => true,
        'user_id' => $user_id,
        'name' => $nome,
        'email' => $email
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function gen_random_uuid() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}
?>