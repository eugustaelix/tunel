<?php
session_start();
require 'conexao.php';

$input = json_decode(file_get_contents('php://input'), true);
$obra_id = $input['obra_id'];
$usuario_id = $_SESSION['usuario_id'];

// Verifica se já curtiu
$stmt = $pdo->prepare("SELECT * FROM liked_works WHERE user_id = ? AND work_id = ?");
$stmt->execute([$usuario_id, $obra_id]);

if ($stmt->fetch()) {
    // Já curtiu - remove
    $stmt = $pdo->prepare("DELETE FROM liked_works WHERE user_id = ? AND work_id = ?");
    $stmt->execute([$usuario_id, $obra_id]);
    echo json_encode(['curtido' => false]);
} else {
    // Não curtiu - adiciona
    $stmt = $pdo->prepare("INSERT INTO liked_works (user_id, work_id) VALUES (?, ?)");
    $stmt->execute([$usuario_id, $obra_id]);
    echo json_encode(['curtido' => true]);
}
?>