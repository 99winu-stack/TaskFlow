<?php

declare(strict_types=1);

/**
 * Maskiert Text für sichere HTML-Ausgaben (Schutz vor Cross-Site Scripting / XSS).
 *
 * Warum diese Funktion?
 * Alles, was ein Nutzer eingibt (z. B. "<script>..."), darf im Browser niemals als
 * echter Code ausgeführt werden. `htmlspecialchars` wandelt solche Zeichen in harmlosen Text um.
 *
 * Fachbegriff: Output Escaping.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Leitet den Browser auf eine andere URL weiter und beendet das Skript sofort.
 *
 * Warum diese Funktion?
 * Verhindert, dass nach einem Redirect versehentlich noch weiterer PHP-Code läuft,
 * und unterstützt das PRG-Muster (Post-Redirect-Get) gegen doppelte Formulare.
 *
 * Rückgabetyp `never`: Signalisiert PHP, dass diese Funktion mit `exit` abbricht.
 */
function redirect(string $path): never
{
    header("Location: {$path}");
    exit;
}

/**
 * Prüft, ob der aktuelle Seitenaufruf per HTTP-POST gesendet wurde.
 *
 * Warum diese Funktion?
 * Schreibende Aktionen (Erstellen, Ändern, Löschen) sollen nur über POST laufen,
 * niemals über einfache GET-Links.
 */
function isPostRequest(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Startet eine PHP-Session mit sicheren Cookie-Einstellungen.
 *
 * Warum reicht ein einfaches `session_start()` oft nicht?
 * Ein Session-Cookie ist wie der digitale Haustürschlüssel eines eingeloggten Users.
 * Diese Einstellungen erschweren Diebstahl und Missbrauch dieses Schlüssels:
 * - `use_strict_mode`: PHP akzeptiert keine fremden, selbst ausgedachten Session-IDs.
 * - `httponly`: JavaScript (`document.cookie`) kann das Cookie nicht lesen -> schützt bei XSS.
 * - `samesite=Lax`: Fremde Websites dürfen das Cookie bei Hintergrund-POSTs nicht mitschicken.
 * - `secure`: Überträgt das Cookie nur verschlüsselt per HTTPS (lokal über HTTP automatisch aus).
 */
function startAppSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $isHttps,
    ]);

    session_start();
}

/**
 * Erzeugt (falls noch nicht vorhanden) ein geheimes CSRF-Token für die aktuelle Session.
 *
 * Fachbegriff: CSRF (Cross-Site Request Forgery).
 * Schutzidee: Ein fremdes Formular auf einer anderen Website kennt dieses zufällige Geheimnis
 * nicht und kann deshalb in deinem Namen keine gültigen POST-Aktionen abschicken.
 * `random_bytes(32)` erzeugt kryptografisch sicheren Zufall (nicht vorhersagbar wie `rand()`).
 */
function getCsrfToken(): string
{
    startAppSession();

    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Prüft, ob das mitgesendete Formular-Token zum geheimen Session-Token passt.
 *
 * Warum `hash_equals()` statt `===`?
 * Ein normales `===` bricht beim ersten falschen Zeichen ab – Angreifer könnten über
 * winzige Zeitunterschiede das Token theoretisch Zeichen für Zeichen erraten (Timing-Attacke).
 * `hash_equals()` prüft immer in konstanter Zeit.
 */
function verifyCsrfToken(?string $token): bool
{
    startAppSession();

    $sessionToken = $_SESSION['csrf_token'] ?? null;

    if (!is_string($sessionToken) || !is_string($token) || $token === '') {
        return false;
    }

    return hash_equals($sessionToken, $token);
}

/**
 * Bricht den Request mit HTTP 403 ab, falls das CSRF-Token im POST fehlt oder ungültig ist.
 *
 * Warum zentral als Funktion?
 * Jeder schreibende POST-Endpunkt (Login, Register, Logout, Tasks) braucht exakt dieselbe Prüfung.
 * Statt sie 5-mal zu kopieren, rufen wir überall nur diese eine Funktion auf.
 */
function requireValidCsrfToken(): void
{
    $submittedToken = $_POST['csrf_token'] ?? null;

    if (!verifyCsrfToken(is_string($submittedToken) ? $submittedToken : null)) {
        http_response_code(403);
        exit('Invalid or missing CSRF token.');
    }
}

/**
 * Erzeugt das versteckte HTML-Eingabefeld für das CSRF-Token in Formularen.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(getCsrfToken()) . '">';
}
