# Employee CRUD

Applicazione PHP e MySQL per gestire dipendenti, foto e account.

[Apri l'applicazione su Altervista](https://pietrohomepagee.altervista.org/employees/dipendenti.php)

## Avvio in XAMPP

1. Avvia Apache e MySQL e copia i file del progetto in una cartella di htdocs.
2. Crea o seleziona il database employees in phpMyAdmin. Importa sql/01_struttura.sql e poi sql/02_demo.sql per generare 1000 dipendenti fittizi.
3. Apri la cartella tramite localhost, registra un account e accedi. La configurazione predefinita è per XAMPP. In hosting imposta le variabili EMPLOYEE_DB_HOST, EMPLOYEE_DB_USER, EMPLOYEE_DB_PASSWORD ed EMPLOYEE_DB_NAME oppure adatta config.php nella copia sul server.
4. Per abilitare la gestione di tutti gli utenti, assegna employee_admin=1 al tuo account tramite phpMyAdmin.

## Funzioni

CRUD dipendenti con foto JPG/PNG, badge validato lato server (esempio MI-IT-0042), ricerca per nome o indirizzo e pagine da 20 risultati. Ogni modifica richiede il login. Gli utenti gestiscono il proprio profilo; gli amministratori gestiscono gli account registrati. Le password sono salvate tramite password_hash e controllate tramite password_verify.
