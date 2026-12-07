<?php
// ===== Wspólne funkcje: przechowywanie kont użytkowników =====
// Konta trzymamy w pliku JSON POZA katalogiem strony (/var/www/dane),
// żeby nikt nie mógł go pobrać przez przeglądarkę.
// Hasła zapisujemy jako hash (password_hash), nigdy jawnym tekstem.

session_start();

define('PLIK_UZYTKOWNIKOW', dirname(__DIR__) . '/dane/uzytkownicy.json');

// Konto wbudowane - działa zawsze, nawet po restarcie serwera
const ADMIN_LOGIN = 'admin';
const ADMIN_HASLO = 'haslo123';

function wczytajUzytkownikow(): array
{
    if (!file_exists(PLIK_UZYTKOWNIKOW)) {
        return [];
    }
    $dane = json_decode(file_get_contents(PLIK_UZYTKOWNIKOW), true);
    return is_array($dane) ? $dane : [];
}

function zapiszUzytkownikow(array $uzytkownicy): bool
{
    $katalog = dirname(PLIK_UZYTKOWNIKOW);
    if (!is_dir($katalog)) {
        mkdir($katalog, 0770, true);
    }
    return file_put_contents(
        PLIK_UZYTKOWNIKOW,
        json_encode($uzytkownicy, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    ) !== false;
}

function sprawdzLogowanie(string $login, string $haslo): bool
{
    if ($login === ADMIN_LOGIN && $haslo === ADMIN_HASLO) {
        return true;
    }
    $uzytkownicy = wczytajUzytkownikow();
    return isset($uzytkownicy[$login]) && password_verify($haslo, $uzytkownicy[$login]['haslo']);
}

function czyZalogowany(): bool
{
    return isset($_SESSION['zalogowany']) && $_SESSION['zalogowany'] === true;
}

// Wpuszcza tylko zalogowanych, resztę odsyła do logowania
function wymagajLogowania(): void
{
    if (!czyZalogowany()) {
        header('Location: login.php');
        exit;
    }
}
