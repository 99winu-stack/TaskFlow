<?php

declare(strict_types=1);

/**
 * Öffentlicher Einstiegspunkt (Controller) für das persönliche TaskFlow-Notizbuch.
 *
 * Schutzlogik:
 * 1. `requireAuth()` lässt nur eingeloggte User durch (Gäste -> `login.php`).
 * 2. `getUserBoardContext()` lädt ausschließlich Projekte des eingeloggten Users.
 * 3. `requireValidCsrfToken()` schützt jede schreibende POST-Aktion vor CSRF.
 */

require dirname(__DIR__) . '/src/db.php';
require dirname(__DIR__) . '/src/helpers.php';
require dirname(__DIR__) . '/src/auth.php';
require dirname(__DIR__) . '/src/tasks.php';

$userId = requireAuth();
$username = getCurrentUsername();

$pdo = getDbConnection();
$context = getUserBoardContext($pdo, $userId);

if ($context === null) {
    http_response_code(500);
    exit('No workspace found for this account.');
}

if (isPostRequest()) {
    requireValidCsrfToken();

    if (isset($_POST['toggle_id'])) {
        toggleTaskDone($pdo, (int) $_POST['toggle_id'], $context['project_id']);
        redirect('index.php');
    }

    if (isset($_POST['edit_id'], $_POST['task'])) {
        updateTaskTitle(
            $pdo,
            (int) $_POST['edit_id'],
            $context['project_id'],
            (string) $_POST['task']
        );
        redirect('index.php');
    }

    if (isset($_POST['delete_id'])) {
        deleteTask($pdo, (int) $_POST['delete_id'], $context['project_id']);
        redirect('index.php');
    }

    if (isset($_POST['task'])) {
        createTask(
            $pdo,
            $context['project_id'],
            $context['column_id'],
            (string) $_POST['task']
        );
        redirect('index.php');
    }
}

$tasks = getTasksForProject($pdo, $context['project_id']);

if (count($tasks) <= 3) {
    $messages = [
        'Need more flows.',
        'Your notebook looks a little empty...',
    ];
} else {
    $messages = [
        'Looking good.',
        'Getting things done.',
        "Keep flowing, but don't overflow",
    ];
}

$message = $messages[array_rand($messages)];

require dirname(__DIR__) . '/templates/home.php';
