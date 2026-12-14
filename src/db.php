<?php

declare(strict_types=1);

/**
 * Stellt die zentrale MySQL-Verbindung per PDO bereit und merkt sie sich für den Request.
 *
 * Warum diese Funktion?
 * Statt überall im Code neue Datenbank-Verbindungen zu öffnen, gibt es genau einen
 * sicheren Einstiegspunkt. Das verhindert doppelte Verbindungen und bündelt
 * wichtige Sicherheits-Einstellungen an einer Stelle.
 *
 * Fachbegriffe:
 * - PDO (PHP Data Objects): Einheitliche, sichere Schnittstelle für Datenbanken in PHP.
 * - Connection Caching (via `static`): Innerhalb eines Seitenaufrufs wird nur 1x verbunden.
 * - Exception: Ein klarer Fehler-Alarm, statt Probleme still zu ignorieren.
 */
function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $envPath = dirname(__DIR__) . '/.env';

    if (!is_file($envPath)) {
        throw new RuntimeException('Konfigurationsdatei .env fehlt.');
    }

    $env = parse_ini_file($envPath);

    if ($env === false) {
        throw new RuntimeException('Konfigurationsdatei .env konnte nicht gelesen werden.');
    }

    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'] as $requiredKey) {
        if (!array_key_exists($requiredKey, $env)) {
            throw new RuntimeException("Fehlender Schlüssel in .env: {$requiredKey}");
        }
    }

    $host = (string) $env['DB_HOST'];
    $port = (string) ($env['DB_PORT'] ?? '3306');
    $dbName = (string) $env['DB_NAME'];

    // DSN (Data Source Name): Verbindungsadresse inkl. utf8mb4 für Umlaute & Emojis.
    $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";

    $pdo = new PDO($dsn, (string) $env['DB_USER'], (string) $env['DB_PASSWORD'], [
        // SQL-Fehler lösen sofort eine Exception aus statt still zu scheitern.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        // Abfragen liefern standardmäßig assoziative Arrays (['title' => '...']).
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        // Echte Prepared Statements in MySQL nutzen (maximaler Schutz vor SQL-Injection).
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
