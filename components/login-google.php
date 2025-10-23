<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

require 'conexao.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['token'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Token não fornecido']);
    exit;
}

$token = $input['token'];

// Decodifica o token manualmente
$parts = explode('.', $token);
if (count($parts) !== 3) {
    http_response_code(400);
    echo json_encode(['error' => 'Token inválido']);
    exit;
}

$payload = $parts[1];
$payload = str_replace(['-', '_'], ['+', '/'], $payload);
$payload .= str_repeat('=', 4 - (strlen($payload) % 4));
$decoded = json_decode(base64_decode($payload), true);

if (!$decoded) {
    http_response_code(400);
    echo json_encode(['error' => 'Não foi possível decodificar o token']);
    exit;
}

// Dados do Google
$google_sub = $decoded['sub'];
$email = $decoded['email'] ?? null;
$name = $decoded['name'] ?? null;
$picture = $decoded['picture'] ?? null;

try {
    // Verifica se já existe um profile com este google_sub
    $stmt = $pdo->prepare("SELECT id FROM profiles WHERE google_sub = :google_sub");
    $stmt->execute(['google_sub' => $google_sub]);
    $existingProfile = $stmt->fetch();

    if ($existingProfile) {
        // Atualiza profile existente
        $stmt = $pdo->prepare("
            UPDATE profiles 
            SET name = :name, avatar_url = :avatar_url, updated_at = NOW() 
            WHERE google_sub = :google_sub
        ");
        $stmt->execute([
            'name' => $name,
            'avatar_url' => $picture,
            'google_sub' => $google_sub
        ]);
        $user_id = $existingProfile['id'];
        
    } else {
        // Cria novo profile
        $user_id = gen_random_uuid();
        $username = 'user' . substr(md5($google_sub . microtime(true)), 0, 8);
        
        $stmt = $pdo->prepare("
            INSERT INTO profiles (id, google_sub, username, name, avatar_url) 
            VALUES (:id, :google_sub, :username, :name, :avatar_url)
        ");
        $stmt->execute([
            'id' => $user_id,
            'google_sub' => $google_sub,
            'username' => $username,
            'name' => $name,
            'avatar_url' => $picture
        ]);
    }

    // SALVA NA SESSÃO
    $_SESSION['usuario_id'] = $user_id;
    $_SESSION['usuario_nome'] = $name;
    $_SESSION['usuario_email'] = $email;
    $_SESSION['usuario_foto'] = $picture;

    echo json_encode([
        'success' => true,
        'user_id' => $user_id,
        'name' => $name,
        'email' => $email,
        'picture' => $picture,
        'redirect' => 'principal.php' // Adiciona o redirect na resposta
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

// Função para gerar UUID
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