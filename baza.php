<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/baza.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("CREATE TABLE IF NOT EXISTS uzytkownicy (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    imie TEXT NOT NULL,
    nazwisko TEXT NOT NULL,
    email TEXT NOT NULL
)");

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM uzytkownicy WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imie = $_POST['imie'] ?? '';
    $nazwisko = $_POST['nazwisko'] ?? '';
    $email = $_POST['email'] ?? '';
    $id = $_POST['id'] ?? '';

    if ($id !== '') {
        $stmt = $pdo->prepare("UPDATE uzytkownicy SET imie = ?, nazwisko = ?, email = ? WHERE id = ?");
        $stmt->execute([$imie, $nazwisko, $email, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO uzytkownicy (imie, nazwisko, email) VALUES (?, ?, ?)");
        $stmt->execute([$imie, $nazwisko, $email]);
    }
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM uzytkownicy WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

$users = $pdo->query("SELECT * FROM uzytkownicy ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zarządzanie bazą danych</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #333;
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .box {
            background-color: #7b907b;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        h2 {
            color: #ffebcd;
            margin-top: 0;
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
        label {
            color: #ff4500;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #ff4500;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background-color: #cc3700;
        }
        .btn-edit {
            background-color: #2b6cb0;
            padding: 6px 14px;
        }
        .btn-edit:hover {
            background-color: #1e4e8c;
        }
        .btn-delete {
            background-color: #9b1c1c;
            padding: 6px 14px;
        }
        .btn-delete:hover {
            background-color: #771515;
        }
        .btn-cancel {
            background-color: #555;
            margin-left: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #5e705e;
            color: #ffebcd;
        }
    </style>
</head>
<body>
    <p><a href="index.html">cofnij</a></p>
    <div class="box">
        <h2><?= $editUser ? 'Edytuj rekord' : 'Dodaj nowy rekord' ?></h2>
        <form method="post" action="">
            <input type="hidden" name="id" value="<?= htmlspecialchars($editUser['id'] ?? '') ?>">

            <label for="imie">Imię:</label>
            <input type="text" id="imie" name="imie" required value="<?= htmlspecialchars($editUser['imie'] ?? '') ?>">

            <label for="nazwisko">Nazwisko:</label>
            <input type="text" id="nazwisko" name="nazwisko" required value="<?= htmlspecialchars($editUser['nazwisko'] ?? '') ?>">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?= htmlspecialchars($editUser['email'] ?? '') ?>">

            <button type="submit" class="btn"><?= $editUser ? 'Zapisz zmiany' : 'Dodaj rekord' ?></button>
            <?php if ($editUser): ?>
                <a href="baza.php" class="btn btn-cancel">Anuluj</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="box">
        <h2>Lista rekordów w bazie</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imię</th>
                    <th>Nazwisko</th>
                    <th>Email</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">Brak rekordów w bazie.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                            <td><?= htmlspecialchars($user['imie']) ?></td>
                            <td><?= htmlspecialchars($user['nazwisko']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <a href="?edit=<?= $user['id'] ?>" class="btn btn-edit">Edytuj</a>
                                <a href="?delete=<?= $user['id'] ?>" class="btn btn-delete" onclick="return confirm('Usunąć ten rekord?')">Usuń</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
