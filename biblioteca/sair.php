<?php
// Garante que a sessão está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpa TODAS as variáveis da sessão
$_SESSION = [];

// Finaliza a sessão
session_unset();
session_destroy();

// Evita que cookies de sessão antigos continuem válidos
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redireciona para o login sempre
header("Location: login.php");
exit;
