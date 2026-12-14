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
