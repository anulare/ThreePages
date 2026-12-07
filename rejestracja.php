<?php
require 'uzytkownicy.php';

$blad = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login  = trim($_POST['login'] ?? '');
    $haslo  = $_POST['password'] ?? '';
    $haslo2 = $_POST['password2'] ?? '';
    $uzytkownicy = wczytajUzytkownikow();

    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $login)) {
        $blad = 'Login: 3–20 znaków (litery, cyfry, _).';
    } elseif (strlen($haslo) < 6) {
        $blad = 'Hasło musi mieć co najmniej 6 znaków.';
    } elseif ($haslo !== $haslo2) {
        $blad = 'Hasła nie są takie same.';
    } elseif ($login === ADMIN_LOGIN || isset($uzytkownicy[$login])) {
        $blad = 'Taki login już istnieje.';
    } else {
        $uzytkownicy[$login] = [
            'haslo' => password_hash($haslo, PASSWORD_DEFAULT),
            'utworzono' => date('Y-m-d H:i'),
        ];
        if (zapiszUzytkownikow($uzytkownicy)) {
            // od razu logujemy nowego użytkownika
            $_SESSION['zalogowany'] = true;
            $_SESSION['user'] = $login;
            header('Location: panel.php');
            exit;
        }
        $blad = 'Nie udało się zapisać konta.';
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #ffffff; color: #333; }
        p { background-color: #7b907b; padding: 15px; border-radius: 10px; display: inline-block; }
        a { color: #ffebcd; text-decoration: none; font-weight: bold; }
        .login-container { width: 360px; margin: 80px auto; background-color: #7b907b; padding: 30px; border-radius: 10px; }
        h2 { color: #ffebcd; text-align: center; margin-top: 0; }
        label { display: block; color: #ff4500; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 10px; margin-bottom: 15px;
            border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%; background-color: #ff4500; color: white; padding: 12px; border: none;
            border-radius: 25px; font-size: 16px; font-weight: bold; cursor: pointer;
        }
        input[type="submit"]:hover { background-color: #cc3700; }
        .error { background-color: rgba(139, 0, 0, 0.85); color: #ffdddd; padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; }
        .link { text-align: center; margin-top: 15px; color: #ffebcd; }
    </style>
</head>
<body>
    <p><a href="index.html">cofnij</a></p>
    <div class="login-container">
        <h2>Rejestracja</h2>

        <?php if ($blad !== ''): ?>
            <div class="error"><?= htmlspecialchars($blad) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label for="login">Login:</label>
            <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>" required>

            <label for="password">Hasło:</label>
            <input type="password" id="password" name="password" required>

            <label for="password2">Powtórz hasło:</label>
            <input type="password" id="password2" name="password2" required>

            <input type="submit" value="Zarejestruj się">
        </form>
        <div class="link">Masz już konto? <a href="login.php">Zaloguj się</a></div>
    </div>
</body>
</html>
