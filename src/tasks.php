<?php

declare(strict_types=1);

/**
 * Lädt das aktive Projekt und die erste Spalte des eingeloggten Users.
 *
 * Schutzlogik (Autorisierung / IDOR-Schutz):
 * Durch `WHERE p.user_id = ?` liefert die Datenbank niemals Projekte eines anderen Accounts.
 *
 * @return array{project_id: int, project_title: string, column_id: int}|null
 */
function getUserBoardContext(PDO $pdo, int $userId): ?array
{
    $stmt = $pdo->prepare(
        'SELECT p.id AS project_id, p.title AS project_title, c.id AS column_id
         FROM projects p
         INNER JOIN board_columns c ON c.project_id = p.id
         WHERE p.user_id = ?
         ORDER BY p.id ASC, c.position ASC, c.id ASC
         LIMIT 1'
    );
    $stmt->execute([$userId]);

    $row = $stmt->fetch();

    if ($row === false) {
        return null;
    }

    return [
        'project_id' => (int) $row['project_id'],
        'project_title' => (string) $row['project_title'],
        'column_id' => (int) $row['column_id'],
    ];
}

/**
 * Lädt alle Tasks eines Projekts in fester Reihenfolge.
 *
 * Fachbegriff: Parameterized Query (Prepared Statement) – schützt vor SQL-Injection.
 */
function getTasksForProject(PDO $pdo, int $projectId): array
{
    $stmt = $pdo->prepare(
        'SELECT id, title, is_done, position
         FROM tasks
         WHERE project_id = ?
         ORDER BY position ASC, id ASC'
    );
    $stmt->execute([$projectId]);

    return $stmt->fetchAll();
}

/**
 * Legt einen neuen Task am Ende der gewünschten Kanban-Spalte an.
 */
function createTask(PDO $pdo, int $projectId, int $columnId, string $title): void
{
    $cleanTitle = trim($title);
    if ($cleanTitle === '') {
        return;
    }

    // Nächste freie Position in der Spalte ermitteln (COALESCE liefert 0, wenn noch leer).
    $posStmt = $pdo->prepare(
        'SELECT COALESCE(MAX(position), 0) + 1 FROM tasks WHERE column_id = ?'
    );
    $posStmt->execute([$columnId]);
    $nextPosition = (int) $posStmt->fetchColumn();

    $stmt = $pdo->prepare(
        'INSERT INTO tasks (project_id, column_id, title, is_done, position)
         VALUES (?, ?, ?, 0, ?)'
    );
    $stmt->execute([$projectId, $columnId, $cleanTitle, $nextPosition]);
}

/**
 * Ändert den Titel eines Tasks (nur wenn er auch wirklich zum Projekt gehört).
 *
 * Warum `AND project_id = ?`?
 * Schutz gegen IDOR (Insecure Direct Object Reference): Selbst wenn jemand eine fremde
 * Task-ID im Formular manipuliert, greift das UPDATE nur für das eigene Projekt.
 */
function updateTaskTitle(PDO $pdo, int $taskId, int $projectId, string $title): void
{
    $cleanTitle = trim($title);
    if ($cleanTitle === '' || $taskId <= 0) {
        return;
    }

    $stmt = $pdo->prepare(
        'UPDATE tasks SET title = ? WHERE id = ? AND project_id = ?'
    );
    $stmt->execute([$cleanTitle, $taskId, $projectId]);
}

/**
 * Schaltet den Erledigt-Status (is_done) eines Tasks zwischen 0 und 1 um.
 *
 * Trick: `1 - is_done` wechselt 0 -> 1 und 1 -> 0 direkt in einer SQL-Abfrage.
 */
function toggleTaskDone(PDO $pdo, int $taskId, int $projectId): void
{
    if ($taskId <= 0) {
        return;
    }

    $stmt = $pdo->prepare(
        'UPDATE tasks SET is_done = 1 - is_done WHERE id = ? AND project_id = ?'
    );
    $stmt->execute([$taskId, $projectId]);
}

/**
 * Löscht einen Task innerhalb des angegebenen Projekts.
 */
function deleteTask(PDO $pdo, int $taskId, int $projectId): void
{
    if ($taskId <= 0) {
        return;
    }

    $stmt = $pdo->prepare(
        'DELETE FROM tasks WHERE id = ? AND project_id = ?'
    );
    $stmt->execute([$taskId, $projectId]);
}
