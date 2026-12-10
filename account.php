<?php
require_once __DIR__ . '/supporto.php';
$nuovo = ($_GET['azione'] ?? '') === 'registrati';
$utente = utente_corrente();
if (!$nuovo && !$utente) {
    vai('login.php');
}
$admin = $utente && (int)$utente['employee_admin'] === 1;
$profilo = null;
$username = '';
$errore = '';
if (!$nuovo) {
    $id = filter_var($_GET['id'] ?? $utente['id'], FILTER_VALIDATE_INT);
    if (!$admin && (int)$id !== (int)$utente['id']) {
        http_response_code(403);
        exit('Accesso riservato.');
    }
    $profilo = query_app('SELECT id, username FROM users WHERE id=?', 'i', $id)->get_result()->fetch_assoc();
    if (!$profilo) {
        vai('error.php');
    }
    $username = $profilo['username'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifica_post();
    $username = trim(testo_post('username'));
    $password = testo_post('password');
    $elimina = !$nuovo && testo_post('azione') === 'elimina';
    if (!$nuovo) {
        $prova = query_app('SELECT password FROM users WHERE id=?', 'i', $utente['id'])->get_result()->fetch_assoc();
        if (!$prova || !password_verify(testo_post('conferma'), $prova['password'])) {
            $errore = 'Conferma con la password del tuo account.';
        }
    }
    if ($errore === '' && !$elimina) {
        if ((!$profilo || $username !== $profilo['username']) && !preg_match('/\A[a-zA-Z0-9._-]{3,32}\z/', $username)) {
            $errore = 'Usa da 3 a 32 lettere, cifre, punti, trattini o underscore per il nome utente.';
        } elseif (($nuovo || $password !== '') && (strlen($password) < 10 || strlen($password) > 72 || strpos($password, "\0") !== false)) {
            $errore = 'Scegli una password da 10 a 72 byte.';
        }
    }
    if ($errore === '') {
        try {
            if ($elimina) {
                query_app('DELETE FROM users WHERE id=?', 'i', $id);
                if ((int)$id === (int)$utente['id']) {
                    $_SESSION = [];
                    session_destroy();
                    vai('login.php');
                }
                vai('utenti.php');
            }
            if ($nuovo) {
                query_app('INSERT INTO users (username,password) VALUES (?,?)', 'ss', $username,
                    password_hash($password, PASSWORD_DEFAULT));
                vai($admin ? 'utenti.php' : 'login.php?registrato=1');
            }
            if ($password !== '') {
                query_app('UPDATE users SET username=?,password=? WHERE id=?', 'ssi', $username,
                    password_hash($password, PASSWORD_DEFAULT), $id);
            } else {
                query_app('UPDATE users SET username=? WHERE id=?', 'si', $username, $id);
            }
            vai('account.php?id=' . (int)$id . '&salvato=1');
        } catch (mysqli_sql_exception $e) {
            $errore = $e->getCode() === 1062 ? 'Nome utente già in uso.' : 'Salvataggio non riuscito.';
        }
    }
}
inizio_pagina($nuovo ? 'Registrazione utente' : 'Profilo utente');
if ($errore !== ''): ?><p class="alert alert-danger"><?= h($errore) ?></p><?php endif;
if (isset($_GET['salvato'])): ?><p class="alert alert-success">Profilo aggiornato.</p><?php endif; ?>
<?php if ($profilo): ?><p>Account n. <?= (int)$id ?> · <?= h($profilo['username']) ?></p><?php endif; ?>
<form method="post">
<?= token_form() ?>
<label class="d-block">Nome utente<input class="form-control" name="username" required value="<?= h($username) ?>"></label>
<label class="d-block"><?= $nuovo ? 'Password' : 'Nuova password (facoltativa)' ?>
<input class="form-control" type="password" name="password" autocomplete="new-password" <?= $nuovo ? 'required' : '' ?>></label>
<?php if (!$nuovo): ?>
<label class="d-block">Conferma con la tua password attuale<input class="form-control" type="password" name="conferma" required autocomplete="current-password"></label>
<?php endif; ?>
<button class="btn btn-primary"><?= $nuovo ? 'Registra utente' : 'Salva modifiche' ?></button>
</form>
<?php if ($profilo): ?>
<details class="mt-4"><summary>Elimina questo account</summary><form method="post">
<?= token_form() ?><input type="hidden" name="azione" value="elimina">
<p>Confermi di voler eliminare l’account <?= h($profilo['username']) ?>?</p>
<label>La tua password attuale <input type="password" name="conferma" required autocomplete="current-password"></label>
<button class="btn btn-danger">Conferma eliminazione</button></form></details>
<?php endif; ?>
<p class="mt-3"><a href="<?= $admin ? 'utenti.php' : 'login.php' ?>"><?= $admin ? 'Gestione utenti' : 'Accedi' ?></a></p>
<?php fine_pagina(); ?>
