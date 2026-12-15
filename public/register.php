<?php

declare(strict_types=1);

/**
 * Controller für die Registrierung eines neuen lokalen Accounts.
 *
 * Ablauf:
 * 1. CSRF-Token prüfen (`requireValidCsrfToken`).
 * 2. Prüfen, ob beide Passwort-Eingaben übereinstimmen.
 * 3. `registerUser()` legt User + erstes Projekt sicher in einer Transaktion an.
 * 4. Danach wird der User direkt eingeloggt und zur Startseite geleitet.
 */

require dirname(__DIR__) . '/src/db.php';
require dirname(__DIR__) . '/src/helpers.php';
require dirname(__DIR__) . '/src/auth.php';

if (getCurrentUserId() !== null) {
    redirect('index.php');
}

$error = null;
$username = '';

if (isPostRequest()) {
    requireValidCsrfToken();

    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

    if ($password !== $passwordConfirm) {
        $error = 'Passwords do not match.';
    } else {
        $pdo = getDbConnection();
        $result = registerUser($pdo, $username, $password);

        if ($result['ok']) {
            loginUser($pdo, $username, $password);
            redirect('index.php');
        }

        $error = $result['error'];
    }
}

require dirname(__DIR__) . '/templates/register.php';
