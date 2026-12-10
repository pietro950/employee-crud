<?php
require_once __DIR__ . '/supporto.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifica_post();
    $_SESSION = [];
    session_destroy();
    vai('login.php');
}
inizio_pagina('Uscita');
?><form method="post"><?= token_form() ?><button class="btn btn-primary">Conferma uscita</button></form><?php fine_pagina(); ?>
