<?php
session_start();

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'database.db');
define('DB_CHARSET', 'utf8');

// Inicializar mensagens de flash
if (!isset($_SESSION['flash_messages'])) {
    $_SESSION['flash_messages'] = [];
}

// Função para adicionar mensagens flash
function flash($message, $category = 'success') {
    $_SESSION['flash_messages'][] = [
        'message' => $message,
        'category' => $category
    ];
}

// Função para exibir mensagens flash
function display_flash_messages() {
    if (!empty($_SESSION['flash_messages'])) {
        foreach ($_SESSION['flash_messages'] as $message) {
            echo '<div class="alert alert-' . htmlspecialchars($message['category']) . '">' . 
                 htmlspecialchars($message['message']) . '</div>';
        }
        // Limpar mensagens após exibir
        $_SESSION['flash_messages'] = [];
    }
}
?>