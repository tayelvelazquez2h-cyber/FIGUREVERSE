<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
function usuarioActual(): ?array {
    return $_SESSION['usuario'] ?? null;
}
function estaAutenticado(): bool {
    return isset($_SESSION['usuario']);
}
function esAdmin(): bool {
    return isset($_SESSION['usuario']) && ($_SESSION['usuario']['rol'] ?? '') === 'administrador';
}
function exigirLogin(string $basePath=''): void {
    if (!estaAutenticado()) {
        header('Location: ' . $basePath . 'auth/login.php?msg=login');
        exit;
    }
}
function exigirAdmin(string $basePath=''): void {
    if (!esAdmin()) {
        http_response_code(403);
        exit('Acceso denegado. Se requiere rol de administrador.');
    }
}
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function validarCsrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Solicitud inválida (CSRF).');
        }
    }
}
