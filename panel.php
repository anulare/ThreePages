<?php
session_start();

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['zalogowany']) || $_SESSION['zalogowany'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel użytkownika</title>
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
        .panel-container {
            width: 460px;
            margin: 80px auto;
            background-color: #7b907b;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: #ffebcd;
        }
        button {
            background-color: #ff4500;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover {
            background-color: #cc3700;
        }
    </style>
</head>
<body>
    <p><a href="index.html">cofnij</a></p>
    <div class="panel-container">
        <h2>Witaj, <?= htmlspecialchars($_SESSION['user']) ?>!</h2>
        <p>To jest strona zabezpieczona dostępna tylko po zalogowaniu.</p>

        <form method="post" action="">
            <button type="submit" name="logout">Wyloguj się</button>
        </form>
    </div>
</body>
</html>
