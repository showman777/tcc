<?php
session_start();

$host = 'localhost';
$db   = 'cardapio_agil';
$user = 'root';
$pass = 'Sebrae@2026';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('Erro na conexão: ' . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}


function sanitizeString($input) {
    if (is_string($input)) {
        $input = trim($input);
        $input = strip_tags($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
    return '';
}

function sanitizeEmail($email) {
    $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

function sanitizeInt($input) {
    return filter_var($input, FILTER_VALIDATE_INT);
}

function sanitizeFloat($input) {
    $input = str_replace(',', '.', $input);
    return filter_var($input, FILTER_VALIDATE_FLOAT);
}


function sanitizeUrl($input) {
    $input = trim($input);
    if (filter_var($input, FILTER_VALIDATE_URL)) {
        return $input;
    }
    return '';
}


function sanitizeCNPJ($cnpj) {
    $cnpj = preg_replace('/[^0-9]/', '', $cnpj);
    return strlen($cnpj) === 14 ? $cnpj : false;
}

function safeOutput($input) {
    if (is_string($input)) {
        return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
    return $input;
}


function isValidPlan($plan) {
    return in_array($plan, ['gratis', 'vitalicio']);
}


function sanitizeFormData($data) {
    $clean = [];
    foreach ($data as $key => $value) {
        if (is_string($value)) {
            $clean[$key] = sanitizeString($value);
        } elseif (is_array($value)) {
            $clean[$key] = sanitizeFormData($value);
        } else {
            $clean[$key] = $value;
        }
    }
    return $clean;
}

define('UPLOAD_DIR', 'uploads/');
define('SITE_URL', 'http://localhost/tcc/');

define('LOGO_BASE64', 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgA...');
?>