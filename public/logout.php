<?php

declare(strict_types=1);

/**
 * Controller für den Logout.
 *
 * Warum nur per POST + CSRF-Token statt einfachem GET-Link?
 * Ein GET-Logout (`/logout.php`) könnte von fremden Websites über ein verstecktes Bild
 * (`<img src="http://localhost:8000/logout.php">`) ausgelöst werden (Logout-CSRF).
 */

require dirname(__DIR__) . '/src/helpers.php';
require dirname(__DIR__) . '/src/auth.php';

if (!isPostRequest()) {
    redirect('index.php');
}

requireValidCsrfToken();
logoutUser();
redirect('login.php');
