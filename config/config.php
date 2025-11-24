<?php
// Configurações gerais do sistema

// Define o timezone para o Brasil
date_default_timezone_set('America/Sao_Paulo');

// Detecta a URL base automaticamente
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script = $_SERVER['SCRIPT_NAME'];
$path = dirname($script);

// Se estiver na raiz, remove a barra extra
if ($path == '/' || $path == '\\') {
    $path = '';
}

define('BASE_URL', $protocol . "://" . $host . $path);

// Inicia a sessão se não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Função auxiliar para redirecionamento
function redirect($url) {
    header("Location: " . BASE_URL . "/" . $url);
    exit;
}

// Função para verificar login
function checkAuth($levels = []) {
    if (!isset($_SESSION['user_id'])) {
        redirect('?route=login');
    }

    if (!empty($levels) && !in_array($_SESSION['user_level'], $levels)) {
        // Acesso negado
        echo "Acesso negado. Você não tem permissão para acessar esta página.";
        exit;
    }
}
