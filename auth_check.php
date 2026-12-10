<?php
require_once __DIR__ . '/supporto.php';
$utente = utente_corrente();
if (!$utente) {
    unset($_SESSION['user_id'], $_SESSION['username']);
    vai('login.php');
}
$_SESSION['username'] = $utente['username'];
