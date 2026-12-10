<?php
require_once __DIR__ . '/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
mysqli_set_charset($link, 'utf8mb4');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function testo_post($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}

function token_form() {
    if (empty($_SESSION['form_token'])) {
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="token" value="' . h($_SESSION['form_token']) . '">';
}

function verifica_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['form_token'])
        || !hash_equals($_SESSION['form_token'], testo_post('token'))) {
        http_response_code(403);
        exit('Richiesta scaduta. Riapri la pagina e riprova.');
    }
}

function vai($percorso) {
    header('Location: ' . $percorso, true, 303);
    exit;
}

// Restituisce uno statement eseguito. I valori esterni viaggiano come parametri.
function query_app($sql, $tipi = '', ...$valori) {
    global $link;
    $stmt = $link->prepare($sql);
    if ($tipi !== '') {
        $stmt->bind_param($tipi, ...$valori);
    }
    $stmt->execute();
    return $stmt;
}

function utente_corrente() {
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return query_app('SELECT id, username, employee_admin FROM users WHERE id=?', 'i',
        $_SESSION['user_id'])->get_result()->fetch_assoc();
}

function inizio_pagina($titolo) {
    ?><!doctype html><html lang="it"><head><meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titolo) ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    </head><body><main class="container py-4" style="max-width:760px">
    <a href="index.php">Dipendenti</a><h1 class="h2 mt-3"><?= h($titolo) ?></h1><?php
}

function fine_pagina() {
    echo '</main></body></html>';
}
