<?php
session_start();

include __DIR__ . '/koneksi.php';

function redirect($url)
{
    header("Location: $url");
    exit;
}

function require_role($role, $loginPath = 'login.php')
{
    if (!isset($_SESSION['id']) || $_SESSION['role'] !== $role) {
        redirect($loginPath);
    }
}

function esc($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function input_post($key, $default = '')
{
    return trim($_POST[$key] ?? $default);
}

function input_get($key, $default = '')
{
    return trim($_GET[$key] ?? $default);
}

function db_escape($value)
{
    global $conn;
    return mysqli_real_escape_string($conn, $value);
}

function flash_message($message = null, $type = 'error')
{
    if ($message === null) {
        if (!empty($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return '<p style="color:' . ($flash['type'] === 'success' ? 'green' : 'red') . '">' . esc($flash['message']) . '</p>';
        }

        return '';
    }

    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type,
    ];
}

function current_user_id()
{
    return $_SESSION['id'] ?? null;
}
