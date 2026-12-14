---
name: code-review
description: >-
  Use when reviewing existing or newly written code in TaskFlow to teach clean
  code, efficiency, security, and maintainability.
---

# Code Review

## Ziel
Code nicht nur „reparieren“, sondern als Lernwerkzeug nutzen: erkennen, was guten von problematischem Code unterscheidet.

## Prüfpunkte
1. **Funktionalität & Edge-Cases**: Funktioniert es auch bei unerwarteten Eingaben?
2. **Sicherheit**: XSS, SQL-Injection, CSRF, fehlende Berechtigungsprüfung (z. B. darf User A Tasks von User B ändern?).
3. **Effizienz & Performance**: Unnötige Schleifen, doppelte DB-Abfragen, zu viel DOM-Manipulation.
4. **Struktur, Größe & Lesbarkeit**: Aussagekräftige Namen, kleine Funktionen mit einer klaren Aufgabe (*Single Responsibility*), hilfreiche Lern-Kommentare, keine Logik im HTML-Template versteckt.

## Ausgabeformat
1. **Was gut gelöst ist** (positive Muster verstärken).
2. **Was wir verbessern können** (nach *Wichtig*, *Empfohlen*, *Nice-to-have*):
   - Stelle im Code nennen
   - **Warum ist das ein Problem / geht das effizienter?** (Fachbegriff nennen & erklären)
   - **Konkreter Verbesserungsvorschlag** (in kleinen Schritten)
3. Fragen, ob wir die Verbesserungen direkt gemeinsam umsetzen sollen.
