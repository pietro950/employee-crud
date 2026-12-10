<?php
// Valori predefiniti per XAMPP locale. Configurare il server in fase di pubblicazione.
$link = mysqli_connect(
    getenv('EMPLOYEE_DB_HOST') ?: 'localhost',
    getenv('EMPLOYEE_DB_USER') ?: 'root',
    getenv('EMPLOYEE_DB_PASSWORD') ?: '',
    getenv('EMPLOYEE_DB_NAME') ?: 'employees'
);
