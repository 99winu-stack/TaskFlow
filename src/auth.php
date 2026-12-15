<?php

declare(strict_types=1);

/**
 * Registriert einen neuen lokalen Account und legt direkt ein leeres Start-Projekt an.
 *
 * Schutzlogik im Detail:
 * 1. Eingaben prüfen: Username-Länge/Zeichen und Passwort-Mindestlänge (8 Zeichen).
 *    Hinweis: Passwörter werden bewusst NICHT getrimmt, da Leerzeichen Teil des Passworts sein können.
 * 2. Passwort-Hashing (`password_hash`): Das Passwort wird mit einem zufälligen "Salt"
 *    unumkehrbar gehasht (Einbahnstraße). Selbst bei einem DB-Leak kennt niemand das Klartext-Passwort.
 * 3. Transaktion: User, Start-Projekt und erste Spalte ("To Do") entstehen nur gemeinsam.
 *
 * @return array{ok: bool, error: ?string, user_id: ?int}
 */
function registerUser(PDO $pdo, string $username, string $password): array
{
    $cleanUsername = trim($username);

    if (strlen($cleanUsername) < 3 || strlen($cleanUsername) > 50) {
        return ['ok' => false, 'error' => 'Username must be between 3 and 50 characters.', 'user_id' => null];
    }

    if (!preg_match('/^[a-zA-Z0-9_.-]+$/', $cleanUsername)) {
        return ['ok' => false, 'error' => 'Username may only contain letters, numbers, "_", "." and "-".', 'user_id' => null];
    }

    if (strlen($password) < 8) {
        return ['ok' => false, 'error' => 'Password must be at least 8 characters long.', 'user_id' => null];
    }

    $existsStmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $existsStmt->execute([$cleanUsername]);

    if ($existsStmt->fetchColumn() !== false) {
        return ['ok' => false, 'error' => 'This username is already taken.', 'user_id' => null];
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $pdo->beginTransaction();

    try {
        $userStmt = $pdo->prepare(
            'INSERT INTO users (username, password_hash) VALUES (?, ?)'
        );
        $userStmt->execute([$cleanUsername, $passwordHash]);
        $userId = (int) $pdo->lastInsertId();

        // Jeder neue Account bekommt sein eigenes leeres Start-Notizbuch inkl. erster Spalte.
        $projectStmt = $pdo->prepare(
            'INSERT INTO projects (user_id, title, description) VALUES (?, ?, ?)'
        );
        $projectStmt->execute([$userId, 'My first notebook', null]);
        $projectId = (int) $pdo->lastInsertId();

        $columnStmt = $pdo->prepare(
            'INSERT INTO board_columns (project_id, name, position) VALUES (?, ?, ?)'
        );
        $columnStmt->execute([$projectId, 'To Do', 0]);

        $pdo->commit();

        return ['ok' => true, 'error' => null, 'user_id' => $userId];
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // SQLSTATE 23000 = Unique-Constraint verletzt (z. B. bei gleichzeitiger Doppel-Registrierung).
        if ($exception->getCode() === '23000') {
            return ['ok' => false, 'error' => 'This username is already taken.', 'user_id' => null];
        }

        throw $exception;
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

/**
 * Prüft Zugangsdaten und meldet den User sicher in der Session an.
 *
 * Schutzlogik im Detail:
 * 1. `password_verify()`: Vergleicht Klartext-Eingabe sicher mit dem gespeicherten Hash.
 * 2. `session_regenerate_id(true)`: Nach dem Login bekommt der Browser eine brandneue
 *    Session-ID und die alte wird gelöscht. Das verhindert "Session Fixation"
 *    (Angreifer schiebt vorher eine bekannte Session-ID unter).
 * 3. Generische Rückgabe `false`: Die UI verrät später nicht, ob der Username falsch war
 *    oder das Passwort (Schutz vor Account-Ausspähung / User Enumeration).
 */
function loginUser(PDO $pdo, string $username, string $password): bool
{
    $cleanUsername = trim($username);

    if ($cleanUsername === '' || $password === '') {
        return false;
    }

    $stmt = $pdo->prepare(
        'SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1'
    );
    $stmt->execute([$cleanUsername]);
    $user = $stmt->fetch();

    if ($user === false || !password_verify($password, (string) $user['password_hash'])) {
        return false;
    }

    // Falls PHP irgendwann einen neueren Hash-Standard einführt, wird der Hash still erneuert.
    if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
        $rehashStmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $rehashStmt->execute([password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
    }

    startAppSession();
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = (string) $user['username'];

    return true;
}

/**
 * Liefert die User-ID des aktuell eingeloggten Accounts oder `null` für Gäste.
 */
function getCurrentUserId(): ?int
{
    startAppSession();

    $userId = $_SESSION['user_id'] ?? null;

    if (!is_int($userId) || $userId <= 0) {
        return null;
    }

    return $userId;
}

/**
 * Liefert den Benutzernamen des eingeloggten Users aus der Session.
 */
function getCurrentUsername(): string
{
    startAppSession();

    $username = $_SESSION['username'] ?? '';

    return is_string($username) ? $username : '';
}

/**
 * Schützt geschützte Seiten: Nicht eingeloggte Besucher werden sofort zum Login geschickt.
 *
 * Warum `redirect('login.php')` mit `exit`?
 * Ohne `exit` würde der nachfolgende PHP-Code der geschützten Seite trotzdem noch weiterlaufen!
 */
function requireAuth(): int
{
    $userId = getCurrentUserId();

    if ($userId === null) {
        redirect('login.php');
    }

    return $userId;
}

/**
 * Meldet den aktuellen User sauber ab und macht sowohl Session-Daten als auch Cookie ungültig.
 *
 * Warum reicht `session_destroy()` allein nicht immer?
 * `session_destroy()` löscht die Daten auf dem Server, aber das `$_SESSION`-Array im laufenden
 * Skript und das Cookie im Browser bleiben sonst noch übrig.
 */
function logoutUser(): void
{
    startAppSession();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }

    session_destroy();
}
