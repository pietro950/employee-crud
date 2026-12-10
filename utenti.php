<?php
require_once __DIR__ . '/auth_check.php';
if (!(int)$utente['employee_admin']) {
    http_response_code(403);
    exit('Accesso riservato agli amministratori.');
}
$rows = query_app('SELECT id, username, employee_admin FROM users ORDER BY username')->get_result();
inizio_pagina('Utenti registrati');
?>
<p><a href="account.php?azione=registrati">Aggiungi utente</a></p>
<table class="table"><thead><tr><th>Nome utente</th><th>Ruolo</th><th>Profilo</th></tr></thead><tbody>
<?php while ($r = $rows->fetch_assoc()): ?>
<tr><td><?= h($r['username']) ?></td><td><?= $r['employee_admin'] ? 'Amministratore' : 'Utente' ?></td>
<td><a href="account.php?id=<?= (int)$r['id'] ?>">Apri profilo</a></td></tr>
<?php endwhile; ?></tbody></table>
<?php fine_pagina(); ?>
