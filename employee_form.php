<?php
require_once __DIR__ . '/auth_check.php';
if (!isset($modifica)) {
    vai('index.php');
}
$nome = $indirizzo = $stipendio = $badge = '';
$haFoto = false;
$errori = [];
if ($modifica) {
    $id = filter_var($_POST['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $row = query_app('SELECT name, address, salary, badge, foto IS NOT NULL AS ha_foto FROM employees WHERE id=?',
        'i', $id)->get_result()->fetch_assoc();
    if (!$row) {
        vai('error.php');
    }
    $nome = $row['name'];
    $indirizzo = $row['address'];
    $stipendio = $row['salary'];
    $badge = $row['badge'];
    $haFoto = $row['ha_foto'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifica_post();
    $nome = trim(testo_post('name'));
    $indirizzo = trim(testo_post('address'));
    $stipendio = trim(testo_post('salary'));
    $badge = trim(testo_post('badge'));
    if (!preg_match("~\A[\p{L}\p{M}][\p{L}\p{M} .'’-]{0,99}\z~u", $nome)) {
        $errori[] = 'Inserisci un nome valido, lungo al massimo 100 caratteri.';
    }
    if ($indirizzo === '' || !preg_match('/\A.{1,255}\z/su', $indirizzo)) {
        $errori[] = 'Inserisci un indirizzo lungo al massimo 255 caratteri.';
    }
    if (!ctype_digit($stipendio) || strlen($stipendio) > 9 || (int)$stipendio < 1) {
        $errori[] = 'Lo stipendio deve essere un numero intero positivo, al massimo di 9 cifre.';
    }
    if (!preg_match('/\A[A-Z]{2}-(IT|HR|OP)-[0-9]{4}\z/', $badge)) {
        $errori[] = 'Badge non valido. Usa due lettere per la sede, IT, HR o OP per il reparto e quattro cifre. Esempio MI-IT-0042.';
    }

    $foto = $mime = null;
    $file = $_FILES['foto'] ?? null;
    if ($file && ($file['error'] ?? null) !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) ||
            filesize($file['tmp_name']) > 1048576) {
            $errori[] = 'Carica un file JPG o PNG di massimo 1 MB.';
        } else {
            $info = @getimagesize($file['tmp_name']);
            if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
                $errori[] = 'Il file deve essere una vera immagine JPG o PNG.';
            } else {
                $foto = file_get_contents($file['tmp_name']);
                $mime = $info['mime'];
            }
        }
    }

    if (!$errori) {
        try {
            if (!$modifica) {
                query_app('INSERT INTO employees (name,address,salary,badge,foto,foto_mime) VALUES (?,?,?,?,?,?)',
                    'ssisss', $nome, $indirizzo, $stipendio, $badge, $foto, $mime);
            } elseif ($foto !== null || isset($_POST['rimuovi_foto'])) {
                query_app('UPDATE employees SET name=?, address=?, salary=?, badge=?, foto=?, foto_mime=? WHERE id=?',
                    'ssisssi', $nome, $indirizzo, $stipendio, $badge, $foto, $mime, $id);
            } else {
                query_app('UPDATE employees SET name=?, address=?, salary=?, badge=? WHERE id=?',
                    'ssisi', $nome, $indirizzo, $stipendio, $badge, $id);
            }
            vai('index.php');
        } catch (mysqli_sql_exception $e) {
            $errori[] = $e->getCode() === 1062 ? 'Questo badge è già assegnato.' : 'Salvataggio non riuscito. Controlla la struttura della tabella.';
        }
    }
}
inizio_pagina($modifica ? 'Modifica dipendente' : 'Aggiungi dipendente');
foreach ($errori as $errore): ?><p class="alert alert-danger"><?= h($errore) ?></p><?php endforeach; ?>
<form method="post" enctype="multipart/form-data">
<?= token_form() ?>
<?php if ($modifica): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
<label class="d-block">Nome<input class="form-control" name="name" maxlength="100" required value="<?= h($nome) ?>"></label>
<label class="d-block">Indirizzo<textarea class="form-control" name="address" maxlength="255" required><?= h($indirizzo) ?></textarea></label>
<label class="d-block">Stipendio<input class="form-control" name="salary" type="number" step="1" min="1" max="999999999" required value="<?= h($stipendio) ?>"></label>
<label class="d-block">Badge<input class="form-control" name="badge" required placeholder="MI-IT-0042" value="<?= h($badge) ?>"></label>
<p>Sede (due lettere), reparto (IT, HR o OP) e quattro cifre.</p>
<?php if ($haFoto): ?><img src="foto.php?id=<?= (int)$id ?>" width="96" alt="Foto attuale">
<label><input name="rimuovi_foto" type="checkbox"> Rimuovi la foto attuale</label><?php endif; ?>
<label class="d-block">Foto JPG o PNG, massimo 1 MB<input class="form-control-file" name="foto" type="file" accept="image/jpeg,image/png"></label>
<button class="btn btn-primary">Salva</button> <a class="btn btn-secondary" href="index.php">Annulla</a>
</form><?php fine_pagina(); ?>
