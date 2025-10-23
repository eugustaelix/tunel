<?php
// proxy.php

// Pega a URL passada como query string
if (!isset($_GET['url'])) {
    http_response_code(400);
    echo "URL não fornecida";
    exit;
}

$url = $_GET['url'];

// Validação básica (opcional, para segurança)
if (!filter_var($url, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    echo "URL inválida";
    exit;
}

// Define headers para retornar imagem
header('Content-Type: image/jpeg'); // assume que são imagens JPEG, pode ajustar
header('Access-Control-Allow-Origin: *');

// Busca a imagem externamente
$img = file_get_contents($url);
if ($img === false) {
    http_response_code(500);
    echo "Erro ao buscar imagem";
    exit;
}

// Retorna a imagem
echo $img;
