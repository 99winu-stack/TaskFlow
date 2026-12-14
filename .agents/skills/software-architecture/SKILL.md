---
name: software-architecture
description: >-
  Use when designing or evolving TaskFlow's architecture, folder structure,
  MySQL database schema, security model, or performance patterns as it grows
  into a Kanban project manager app.
---

# Software Architecture

## Ziel
Aus einem einfachen Ein-Datei-Skript schrittweise eine saubere, modulare Web-App-Architektur bauen – und dabei erklären, *wie* gute Architektur entsteht.

## Vorgehen
1. **Problem & Wachstumspfad einordnen**: Erkläre zuerst, *warum* die bisherige Struktur an Grenzen stößt (z. B. bei Kanban-Boards, Spalten, Projekten, Usern).
2. **Zielbild & Optionen zeigen**:
   - Stelle mindestens 2 Optionen vor (z. B. *einfache funktionale Trennung* vs. *klassisches MVC-Muster*), erkläre die Fachbegriffe und vergleiche Vor-/Nachteile.
3. **Wichtige Architektur- & Effizienz-Themen aktiv einbringen**:
   - **Trennung der Schichten**: Routing/Controller, Business-Logik, Datenbankzugriff, Views/Templates.
   - **Datenbank-Design**: Normalisierung, Fremdschlüssel (`FOREIGN KEY`), Indizes, Sortierreihenfolge für Kanban-Karten (z. B. `position`).
   - **Effizienz**: Vermeidung unnötiger DB-Abfragen (N+1-Problem), saubere JSON-APIs für Drag-&-Drop im Kanban-Board.
   - **Sicherheit**: XSS (`htmlspecialchars`), SQLi (Prepared Statements), CSRF-Schutz, sichere Sessions & Passwort-Hashing (`password_hash`).
4. **In kleinen Stufen umsetzen**: Selbst wenn das Zielbild größer ist, wird es anschließend Schritt für Schritt (max. wenige verbundene Funktionen pro Schritt) aufgebaut – keine riesigen Klassen auf Vorrat.
5. **Freigabe einholen**: Größere Umstrukturierungen oder Schema-Änderungen erst als klaren Bauplan vorstellen und auf Zustimmung warten.
