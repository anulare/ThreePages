<?php
require 'uzytkownicy.php';

$error = '';

if (czyZalogowany()) {
    header('Location: panel.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (sprawdzLogowanie($login, $pass)) {
        session_regenerate_id(true);
        $_SESSION['zalogowany'] = true;
        $_SESSION['user'] = $login;
        header('Location: panel.php');
        exit;
    } else {
        $error = 'Nieprawidłowy login lub hasło.';
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #333;
        }
        p {
            background-color: #7b907b;
            padding: 15px;
            border-radius: 10px;
            display: inline-block;
        }
        a {
            color: #ffebcd;
            text-decoration: none;
            font-weight: bold;
        }
        .login-container {
            width: 360px;
            margin: 80px auto;
            background-color: #7b907b;
            padding: 30px;
            border-radius: 10px;
        }
        h2 {
            color: #ffebcd;
            text-align: center;
            margin-top: 0;
        }
        label {
            display: block;
            color: #ff4500;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #ff4500;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #cc3700;
        }
        .error {
            background-color: rgba(139, 0, 0, 0.85);
            color: #ffdddd;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }
        .link {
            text-align: center;
            margin-top: 15px;
            color: #ffebcd;
        }
    </style>
</head>
<body>
    <p><a href="index.html">cofnij</a></p>
    <div class="login-container">
        <h2>Logowanie</h2>

        <?php if ($error !== ''): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label for="login">Login:</label>
            <input type="text" id="login" name="login" required>

            <label for="password">Hasło:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" value="Zaloguj się">
        </form>
        <div class="link">Nie masz konta? <a href="rejestracja.php">Zarejestruj się</a></div>
    </div>
</body>
</html>
