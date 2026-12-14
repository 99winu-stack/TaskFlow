<?php

declare(strict_types=1);

/**
 * Stellt temporär einen Standard-User, ein Standard-Projekt und eine erste Spalte bereit,
 * bis das Login-System (Schritt 3) eingebaut ist.
 *
 * Warum diese Funktion?
 * Unser neues Datenbank-Schema verknüpft jeden Task mit einem Projekt und einer Spalte.
 * Damit die App schon jetzt sofort testbar ist, legen wir bei leerer DB einmalig
 * einen lokalen Standard-Arbeitsbereich an.
 *
 * Fachbegriff: Datenbank-Transaktion (`beginTransaction` / `commit` / `rollBack`).
 * Entweder klappen alle 3 INSERTs zusammen – oder keiner (kein halber Datenzustand).
 *
 * @return array{user_id: int, project_id: int, column_id: int}
 */
function ensureDefaultBoardContext(PDO $pdo): array
{
    $stmt = $pdo->query(
        'SELECT p.user_id, p.id AS project_id, c.id AS column_id
         FROM projects p
         INNER JOIN board_columns c ON c.project_id = p.id
         ORDER BY p.id ASC, c.position ASC, c.id ASC
         LIMIT 1'
    );

    $existing = $stmt->fetch();

    if ($existing !== false) {
        return [
            'user_id' => (int) $existing['user_id'],
            'project_id' => (int) $existing['project_id'],
            'column_id' => (int) $existing['column_id'],
        ];
    }

    $pdo->beginTransaction();

    try {
        $userId = $pdo->query('SELECT id FROM users ORDER BY id ASC LIMIT 1')->fetchColumn();

        if ($userId === false) {
            $userStmt = $pdo->prepare(
                'INSERT INTO users (username, password_hash) VALUES (?, ?)'
            );
            $userStmt->execute([
                'local_user',
                password_hash('change-me-later', PASSWORD_DEFAULT),
            ]);
            $userId = (int) $pdo->lastInsertId();
        } else {
            $userId = (int) $userId;
        }

        $projectStmt = $pdo->prepare(
            'INSERT INTO projects (user_id, title, description) VALUES (?, ?, ?)'
        );
        $projectStmt->execute([
            $userId,
            'Mein erstes Notizbuch',
            'Temporäres Standard-Projekt bis zur Multi-Projekt-Ansicht.',
        ]);
        $projectId = (int) $pdo->lastInsertId();

        $columnStmt = $pdo->prepare(
            'INSERT INTO board_columns (project_id, name, position) VALUES (?, ?, ?)'
        );
        $columnStmt->execute([$projectId, 'To Do', 0]);
        $columnId = (int) $pdo->lastInsertId();

        $pdo->commit();

        return [
            'user_id' => $userId,
            'project_id' => $projectId,
            'column_id' => $columnId,
        ];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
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
 * Erste Schutzstufe gegen IDOR (unbefugten Zugriff auf fremde Datensätze per ID).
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
