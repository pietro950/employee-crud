-- Selezionare il database di Employee in phpMyAdmin prima dell'importazione.
-- Su XAMPP è employees. Su Altervista usare il database assegnato al sito.
-- Le tabelle esistenti e gli account sono riutilizzati.
CREATE TABLE IF NOT EXISTS employees (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    salary INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET @modifica = IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='employees' AND column_name='badge'), 'SELECT 1', 'ALTER TABLE employees ADD COLUMN badge VARCHAR(10) NULL');
PREPARE azione FROM @modifica;
EXECUTE azione;
DEALLOCATE PREPARE azione;

SET @modifica = IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='employees' AND column_name='foto'), 'SELECT 1', 'ALTER TABLE employees ADD COLUMN foto MEDIUMBLOB NULL');
PREPARE azione FROM @modifica;
EXECUTE azione;
DEALLOCATE PREPARE azione;

SET @modifica = IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='employees' AND column_name='foto_mime'), 'SELECT 1', 'ALTER TABLE employees ADD COLUMN foto_mime VARCHAR(32) NULL');
PREPARE azione FROM @modifica;
EXECUTE azione;
DEALLOCATE PREPARE azione;

SET @modifica = IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='employee_admin'), 'SELECT 1', 'ALTER TABLE users ADD COLUMN employee_admin TINYINT NOT NULL DEFAULT 0');
PREPARE azione FROM @modifica;
EXECUTE azione;
DEALLOCATE PREPARE azione;

SET @modifica = IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='users' AND column_name='password' AND data_type IN ('char','varchar') AND character_maximum_length < 255), 'ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL', 'SELECT 1');
PREPARE azione FROM @modifica;
EXECUTE azione;
DEALLOCATE PREPARE azione;

SET @modifica = IF((SELECT COUNT(*) FROM (
    SELECT index_name FROM information_schema.statistics
    WHERE table_schema=DATABASE() AND table_name='employees' AND non_unique=0
    GROUP BY index_name HAVING COUNT(*)=1 AND MAX(column_name)='badge'
) AS indici), 'SELECT 1', 'ALTER TABLE employees ADD UNIQUE INDEX uq_employee_badge (badge)');
PREPARE azione FROM @modifica;
EXECUTE azione;
DEALLOCATE PREPARE azione;

SET @modifica = IF((SELECT COUNT(*) FROM (
    SELECT index_name FROM information_schema.statistics
    WHERE table_schema=DATABASE() AND table_name='users' AND non_unique=0
    GROUP BY index_name HAVING COUNT(*)=1 AND MAX(column_name)='username'
) AS indici), 'SELECT 1', 'ALTER TABLE users ADD UNIQUE INDEX uq_employee_username (username)');
PREPARE azione FROM @modifica;
EXECUTE azione;
DEALLOCATE PREPARE azione;

