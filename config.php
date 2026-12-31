<?php
declare(strict_types=1);

// ===== CAMBIA SOLO ESTOS DATOS =====
const DB_HOST = 'localhost:3307';
const DB_NAME = 'comidas_express';
const DB_USER = 'root';
const DB_PASS = 'Carlos2108.';
// ===================================

// SOLO para demostración local: muestra un enlace de recuperación en pantalla.
// Desactivar y configurar envío por correo antes de publicar en Internet.
const DEMO_RESET = true;

date_default_timezone_set('America/Bogota');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function check_csrf(): void {
    if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) {
        throw new RuntimeException('Solicitud inválida. Recarga la página.');
    }
}
function auth(): void {
    if (empty($_SESSION['uid'])) {
        header('Location: index.php');
        exit;
    }
}
function money(int $n): string {
    return '$'.number_format($n, 0, ',', '.').' COP';
}
function go(string $url): void {
    header('Location: '.$url);
    exit;
}
function error_text(Throwable $e): string {
    if ($e instanceof PDOException) {
        error_log($e->getMessage());
        return 'Error de base de datos. Revisa config.php y que hayas importado database.sql.';
    }
    return $e->getMessage();
}
function page_top(string $title): void {
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>'.h($title).' - Comidas Express</title><link rel="stylesheet" href="estilos.css">'
       . '</head><body><main><h1>Comidas Express</h1><h2>'.h($title).'</h2>';
}
function page_bottom(): void {
    echo '</main></body></html>';
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="'.h(csrf()).'">';
}
