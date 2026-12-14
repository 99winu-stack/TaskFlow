<?php

declare(strict_types=1);

/**
 * Öffentlicher Einstiegspunkt (Controller) für die TaskFlow-Startseite.
 *
 * Aufgabe dieser Datei:
 * 1. Bausteine laden (`src/`)
 * 2. POST-Aktionen verarbeiten und per Redirect (PRG-Muster) antworten
 * 3. Daten für die Ansicht laden und an das HTML-Template (`templates/home.php`) übergeben
 */

require dirname(__DIR__) . '/src/db.php';
require dirname(__DIR__) . '/src/helpers.php';
require dirname(__DIR__) . '/src/tasks.php';

$pdo = getDbConnection();
$context = ensureDefaultBoardContext($pdo);

if (isPostRequest()) {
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
