<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/config.php';

function dip_html($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function dip_pagina($query, $pagina) {
    return '?' . http_build_query(['q' => $query, 'pagina' => $pagina]);
}

$query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$pagina = max(1, (int) filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT));
$perPagina = 20;
// I caratteri % e _ digitati dall'utente devono essere cercati letteralmente.
$pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
$filtro = " WHERE name LIKE ? ESCAPE '!' OR address LIKE ? ESCAPE '!'";
$righe = [];
$errore = false;
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_set_charset($link, 'utf8mb4');
    $conteggio = mysqli_prepare($link, 'SELECT COUNT(*) FROM employees' . $filtro);
    mysqli_stmt_bind_param($conteggio, 'ss', $pattern, $pattern);
    mysqli_stmt_execute($conteggio);
    mysqli_stmt_bind_result($conteggio, $totale);
    mysqli_stmt_fetch($conteggio);
    mysqli_stmt_close($conteggio);
    $pagine = max(1, (int) ceil($totale / $perPagina));
    $pagina = min($pagina, $pagine);
    $offset = ($pagina - 1) * $perPagina;

    $lista = mysqli_prepare($link, 'SELECT id, name, address, salary FROM employees' .
        $filtro . ' ORDER BY id LIMIT ? OFFSET ?');
    mysqli_stmt_bind_param($lista, 'ssii', $pattern, $pattern, $perPagina, $offset);
    mysqli_stmt_execute($lista);
    mysqli_stmt_bind_result($lista, $id, $nome, $indirizzo, $stipendio);
    while (mysqli_stmt_fetch($lista)) {
        $righe[] = [(int) $id, $nome, $indirizzo, $stipendio];
    }
    mysqli_stmt_close($lista);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    $errore = true;
    error_log($e->getMessage());
}
?>
<!doctype html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dipendenti</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f6fa;color:#192f45;font:1rem/1.5 system-ui,sans-serif}
main{max-width:70rem;margin:auto;padding:2rem 1rem}header,form,nav,.azioni{display:flex;align-items:center;gap:1rem;flex-wrap:wrap}
header{justify-content:space-between}h1{margin:.5rem 0}form{background:white;padding:1rem;margin:1.5rem 0}
input,button{padding:.5rem .7rem;font:inherit}input{max-width:100%}button{background:#16446b;color:white;border:0;border-radius:.25rem;cursor:pointer}
a{color:#124f80}.tabella{overflow-x:auto;background:white}table{border-collapse:collapse;width:100%}
th,td{text-align:left;padding:.65rem .8rem;border-bottom:1px solid #d5dee7}th{background:#e2ebf3}nav{margin:1rem 0}
</style>
</head>
<body><main>
<header><h1>Dipendenti</h1><div class="azioni"><a href="create.php">Aggiungi dipendente</a><a href="account.php">Il mio profilo</a>
<?php if ((int)$utente['employee_admin']): ?><a href="utenti.php">Gestione utenti</a><?php endif; ?>
<form style="padding:0;margin:0" action="logout.php" method="post"><?= token_form() ?><button>Esci</button></form></div></header>
<form method="get">
<label for="q">Nome o indirizzo</label>
<input id="q" name="q" type="search" value="<?= dip_html($query) ?>">
<button type="submit">Cerca</button>
<?php if ($query !== ''): ?><a href="?pagina=1">Azzera ricerca</a><?php endif; ?>
</form>
<?php if ($errore): ?>
<p>Impossibile leggere la tabella employees. Controlla la configurazione del database.</p>
<?php elseif (!$righe): ?>
<p>Nessun dipendente trovato.</p>
<?php else: ?>
<p>Risultati <?= $offset + 1 ?>–<?= $offset + count($righe) ?> di <?= (int) $totale ?></p>
<div class="tabella"><table>
<thead><tr><th>ID</th><th>Nome</th><th>Indirizzo</th><th>Stipendio</th><th>Azioni</th></tr></thead>
<tbody>
<?php foreach ($righe as [$id, $nome, $indirizzo, $stipendio]): ?>
<tr>
<td><?= $id ?></td><td><?= dip_html($nome) ?></td><td><?= dip_html($indirizzo) ?></td><td><?= dip_html($stipendio) ?></td>
<td><div class="azioni">
<?php foreach (['read.php' => 'Apri', 'update.php' => 'Modifica', 'delete.php' => 'Elimina'] as $file => $etichetta): ?>
<a href="<?= $file ?>?id=<?= $id ?>"><?= $etichetta ?></a>
<?php endforeach; ?>
</div></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<nav aria-label="Pagine dei risultati">
<?php if ($pagina > 1): ?><a href="<?= dip_html(dip_pagina($query, $pagina - 1)) ?>">Precedente</a><?php endif; ?>
<span>Pagina <?= $pagina ?> di <?= $pagine ?></span>
<?php if ($pagina < $pagine): ?><a href="<?= dip_html(dip_pagina($query, $pagina + 1)) ?>">Successiva</a><?php endif; ?>
</nav>
<?php endif; ?>
</main></body></html>
