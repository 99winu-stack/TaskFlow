-- ============================================================================
-- TaskFlow – Datenbank-Bauplan (Schema)
-- Enthält NUR die Tabellenstruktur, niemals persönliche Daten.
--
-- Lokale Nutzung (Beispiel im Terminal):
--   1) Leere Datenbank einmalig anlegen (Name wie in .env unter DB_NAME):
--      CREATE DATABASE IF NOT EXISTS taskflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   2) Dieses Schema importieren:
--      mysql -u root -p taskflow < database/schema.sql
-- ============================================================================

-- Fachbegriff "utf8mb4": Speichert alle Unicode-Zeichen inkl. Umlaute & Emojis.
-- Fachbegriff "InnoDB": MySQL-Speicher-Engine, die Beziehungen (FOREIGN KEY) unterstützt.

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    -- Passwörter werden niemals im Klartext gespeichert, sondern als Hash (password_hash).
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    -- Fremdschlüssel (FOREIGN KEY): Verknüpft jedes Projekt eindeutig mit einem User.
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Index beschleunigt Abfragen wie "Zeige alle Projekte von User X".
    INDEX idx_projects_user (user_id),
    -- ON DELETE CASCADE: Wird ein User gelöscht, werden seine Projekte automatisch mitgelöscht.
    CONSTRAINT fk_projects_user
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS board_columns (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    name VARCHAR(60) NOT NULL,
    -- position speichert die Spalten-Reihenfolge von links nach rechts (0, 1, 2, ...).
    position INT UNSIGNED NOT NULL DEFAULT 0,
    -- WIP-Limit (Work In Progress): Max. erlaubte Tasks in dieser Spalte (NULL = kein Limit).
    wip_limit TINYINT UNSIGNED NULL,

    INDEX idx_columns_project_pos (project_id, position),
    CONSTRAINT fk_columns_project
        FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    column_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NULL,
    -- ENUM erlaubt nur fest definierte Werte direkt auf Datenbank-Ebene.
    priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    is_done TINYINT(1) NOT NULL DEFAULT 0,
    -- position speichert die Reihenfolge der Karten innerhalb einer Spalte.
    position INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_tasks_project (project_id),
    INDEX idx_tasks_column_pos (column_id, position),
    CONSTRAINT fk_tasks_project
        FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE,
    CONSTRAINT fk_tasks_column
        FOREIGN KEY (column_id) REFERENCES board_columns (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS checklist_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task_id INT UNSIGNED NOT NULL,
    content VARCHAR(255) NOT NULL,
    is_done TINYINT(1) NOT NULL DEFAULT 0,
    position INT UNSIGNED NOT NULL DEFAULT 0,

    INDEX idx_checklist_task_pos (task_id, position),
    CONSTRAINT fk_checklist_task
        FOREIGN KEY (task_id) REFERENCES tasks (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
