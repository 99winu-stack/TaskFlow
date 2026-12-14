---
name: feature-development
description: >-
  Use when implementing new features or bugfixes in TaskFlow (e.g., Kanban board,
  drag-and-drop, user accounts, task status, filtering), deliberately using clean
  patterns in small increments with explanatory learning comments.
---

# Feature Development

## Ziel
Features für den Projektmanager in kleinen, verständlichen Paketen umsetzen und dabei aktiv saubere Programmiertechniken vermitteln.

## Schritte
1. **Anforderung & Edge-Cases klären**:
   - Was soll funktionieren? Was kann schiefgehen (leere Eingaben, falsche IDs, fehlende Rechte)?
2. **Kleines Arbeitspaket abstimmen**:
   - Teile größere Features in kleine Ausbauschritte.
   - Pro Schritt nur **1 Funktion oder ein kleines, verbundenes Paket aus 3–4 Funktionen** (keine kompletten Klassen mit vielen fertigen Methoden auf einmal).
   - Kurz zeigen, welche Dateien/Tabellen angefasst werden und welche neuen Konzepte zum Einsatz kommen. Bei größeren Änderungen zuerst Zustimmung einholen.
3. **Sauber implementieren (inkl. Lern-Kommentare)**:
   - Bewusst gute Techniken einsetzen (z. B. Hilfsfunktionen statt Code-Duplikate, klare HTTP-Statuscodes, Fetch API für asynchrone Kanban-Updates, sauberes Error Handling).
   - Effizienz und Sicherheit direkt mitbauen (statt „später nachzurüsten“).
   - **Lern-Kommentare direkt im Code** ergänzen: Warum existiert die Funktion? Welcher Fachbegriff / welches Prinzip wird genutzt?
4. **Lern-Zusammenfassung nach der Umsetzung**:
   - **Was wurde gebaut?**
   - **Welche neuen Konzepte/Fachbegriffe stecken drin?** (kurz und verständlich erklärt)
   - **Wie testen wir es?** (konkrete Schritte zum Ausprobieren im Browser)
5. **Git-Hinweis**: Nicht ohne Zustimmung committen oder pushen.
