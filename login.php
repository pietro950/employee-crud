<?php
// login.php
require_once __DIR__ . "/supporto.php";

// Pagina di destinazione dopo il login (es. read.php?id=5)
$next = $_GET['next'] ?? $_POST['next'] ?? '';

// Se già loggato, vai alla pagina richiesta (next) o alla dashboard
if (!is_string($next) || !preg_match('~\A(?:(?:create|index|dipendenti|account)\.php|(?:read|update|delete)\.php\?id=[1-9][0-9]*)\z~', $next)) {
    $next = '';
}
if (utente_corrente()) {
    if (!empty($next)) {
        header("location: " . $next);
    } else {
        header("location: index.php");
    }
    exit;
}

$login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verifica_post();
    $username = trim(testo_post("username"));
    $password = testo_post("password");

    if ($username === "" || $password === "" || strpos($password, "\0") !== false) {
        $login_err = "Inserisci username e password.";
    } else {
        $sql = "SELECT id, username, password FROM users WHERE username = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $username;

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);

                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $username_db, $hashed_password);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($password, $hashed_password)) {
                            // Password corretta, avvia sessione e vai alla pagina richiesta
                            session_regenerate_id(true);
                            $_SESSION["user_id"] = $id;
                            $_SESSION["username"] = $username_db;
                            $redirect = !empty($next) ? $next : "index.php";
                            header("location: " . $redirect);
                            exit;
                        } else {
                            $login_err = "Username o password non validi.";
                        }
                    }
                } else {
                    $login_err = "Username o password non validi.";
                }
            } else {
                $login_err = "Oops! Qualcosa è andato storto. Riprova più tardi.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background: #f8f9fa; }
        .wrapper { width: 400px; margin: 100px auto; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mt-5 mb-3 text-center">Accesso richiesto</h2>
                    <div class="card">
                        <div class="card-body">
                            <?php
                            if (!empty($login_err)) {
                                echo '<div class="alert alert-danger">' . $login_err . '</div>';
                            }
                            ?>
                            <?php if (isset($_GET['registrato'])): ?><p>Registrazione completata. Accedi con il tuo account.</p><?php endif; ?>
                            <p><a href="account.php?azione=registrati">Registra un account</a></p>
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                <?= token_form() ?>
                                <?php if (!empty($next)): ?>
                                    <input type="hidden" name="next" value="<?php echo htmlspecialchars($next); ?>">
                                <?php endif; ?>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="form-group text-right">
                                    <input type="submit" class="btn btn-primary" value="Accedi">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
