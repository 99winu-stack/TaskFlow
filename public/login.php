<?php

declare(strict_types=1);

/**
 * Controller für die Login-Seite.
 *
 * Schutzlogik:
 * - Eingeloggte User werden direkt zur Startseite geleitet.
 * - Bei POST wird zuerst das CSRF-Token geprüft (`requireValidCsrfToken`).
 * - Fehlermeldungen sind bewusst allgemein ("Invalid username or password"),
 *   damit Angreifer nicht herausfinden können, welche Usernamen existieren.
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

    if (loginUser(getDbConnection(), $username, $password)) {
        redirect('index.php');
    }

    $error = 'Invalid username or password.';
}

require dirname(__DIR__) . '/templates/login.php';
