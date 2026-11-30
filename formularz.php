<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Formularz</title>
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
        a:hover {
            text-decoration: underline;
        }
        .form-container {
            background-color: #7b907b;
            padding: 30px;
            border-radius: 10px;
        }
        label {
            color: #ff4500;
            font-weight: bold;
            font-size: 16px;
        }
        input[type="text"],
        input[type="password"],
        input[type="date"],
        input[type="tel"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: inherit;
            background-color: #fff;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #ff4500;
            box-shadow: 0 0 5px rgba(255, 69, 0, 0.5);
            outline: none;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        input[type="submit"] {
            background-color: #ff4500;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s, box-shadow 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #cc3700;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.3);
            transform: translateY(-2px);
        }
        input[type="submit"]:active {
            background-color: #992900;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transform: translateY(1px) scale(0.97);
        }
        .checkbox-text {
            color: #ff4500;
            font-weight: bold;
        }
        .result-box {
            background-color: #f4f7f4;
            border-left: 5px solid #ff4500;
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            color: #222;
        }
    </style>
</head>
<body>
    <p><a href="index.html">← cofnij</a></p>

    <table width="540" align="center" class="form-container">
        <tr>
            <td>
                <form action="" method="post">
                    <table border="0" width="100%" cellpadding="8">
                        <tr>
                            <td align="right" valign="top" width="35%"><label for="imie">imię</label></td>
                            <td width="65%">
                                <input type="text" id="imie" name="imie" placeholder="np. Jan">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="nazwisko">nazwisko</label></td>
                            <td>
                                <input type="text" id="nazwisko" name="nazwisko" placeholder="np. Kowalski">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="ulica">ulica</label></td>
                            <td>
                                <input type="text" id="ulica" name="ulica">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="miasto">miasto</label></td>
                            <td>
                                <input type="text" id="miasto" name="miasto">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="haslo">hasło</label></td>
                            <td>
                                <input type="password" id="haslo" name="haslo">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="data_urodzenia">data urodzenia</label></td>
                            <td>
                                <input type="date" id="data_urodzenia" name="data_urodzenia">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="telefon">telefon</label></td>
                            <td>
                                <input type="tel" id="telefon" name="telefon" placeholder="123 456 789 lub +48 123 456 789">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="wojewodztwo">województwo</label></td>
                            <td>
                                <select id="wojewodztwo" name="wojewodztwo">
                                    <option value="">-- wybierz województwo --</option>
                                    <option value="dolnośląskie">dolnośląskie</option>
                                    <option value="kujawsko-pomorskie">kujawsko-pomorskie</option>
                                    <option value="lubelskie">lubelskie</option>
                                    <option value="lubuskie">lubuskie</option>
                                    <option value="łódzkie">łódzkie</option>
                                    <option value="małopolskie">małopolskie</option>
                                    <option value="mazowieckie">mazowieckie</option>
                                    <option value="opolskie">opolskie</option>
                                    <option value="podkarpackie">podkarpackie</option>
                                    <option value="podlaskie">podlaskie</option>
                                    <option value="pomorskie">pomorskie</option>
                                    <option value="śląskie">śląskie</option>
                                    <option value="świętokrzyskie">świętokrzyskie</option>
                                    <option value="warmińsko-mazurskie">warmińsko-mazurskie</option>
                                    <option value="wielkopolskie">wielkopolskie</option>
                                    <option value="zachodniopomorskie">zachodniopomorskie</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="email">email</label></td>
                            <td>
                                <input type="email" id="email" name="email" placeholder="jan.kowalski@domena.pl">
                            </td>
                        </tr>
                        <tr>
                            <td align="right" valign="top"><label for="uwagi">uwagi</label></td>
                            <td><textarea id="uwagi" name="uwagi"></textarea></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="checkbox" id="prawo_jazdy" name="prawo_jazdy" value="Tak">
                                <span class="checkbox-text"><label for="prawo_jazdy">prawo jazdy</label></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="center">
                                <br>
                                <input type="submit" value="Wyślij">
                            </td>
                        </tr>
                    </table>
                </form>

                <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                    <div class="result-box">
                        <h3>Przesłane dane:</h3>
                        <ul>
                            <li><strong>Imię:</strong> <?= htmlspecialchars($_POST['imie'] ?? '') ?></li>
                            <li><strong>Nazwisko:</strong> <?= htmlspecialchars($_POST['nazwisko'] ?? '') ?></li>
                            <li><strong>Ulica:</strong> <?= htmlspecialchars($_POST['ulica'] ?? '') ?></li>
                            <li><strong>Miasto:</strong> <?= htmlspecialchars($_POST['miasto'] ?? '') ?></li>
                            <li><strong>Hasło:</strong> <?= htmlspecialchars($_POST['haslo'] ?? '') ?></li>
                            <li><strong>Data urodzenia:</strong> <?= htmlspecialchars($_POST['data_urodzenia'] ?? '') ?></li>
                            <li><strong>Telefon:</strong> <?= htmlspecialchars($_POST['telefon'] ?? '') ?></li>
                            <li><strong>Województwo:</strong> <?= htmlspecialchars($_POST['wojewodztwo'] ?? '') ?></li>
                            <li><strong>Email:</strong> <?= htmlspecialchars($_POST['email'] ?? '') ?></li>
                            <li><strong>Uwagi:</strong> <?= nl2br(htmlspecialchars($_POST['uwagi'] ?? '')) ?></li>
                            <li><strong>Prawo jazdy:</strong> <?= isset($_POST['prawo_jazdy']) ? 'Tak' : 'Nie' ?></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</body>
</html>
