<?php
require_once __DIR__ . '/auth_check.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$row = query_app('SELECT foto,foto_mime FROM employees WHERE id=?', 'i', $id)->get_result()->fetch_assoc();
if (!$row || $row['foto'] === null || !in_array($row['foto_mime'], ['image/jpeg','image/png'], true)) {
    http_response_code(404);
    exit;
}
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
header('Content-Type: ' . $row['foto_mime']);
echo $row['foto'];
