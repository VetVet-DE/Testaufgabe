# Testaufgabe - Docker Fullstack (Angular + PHP + Nginx + MariaDB)

Dieses Projekt ist eine saubere, komplett containerisierte Basis fuer eine Bewerber-Testaufgabe.
Alles laeuft in Docker: Frontend (Angular), Backend (Plain PHP), Reverse Proxy (Nginx) und Datenbank (MariaDB).

## Architektur

- `nginx`: zentraler Entry Point (extern erreichbar auf Port `8080`)
- `frontend`: Angular Dev Server
- `backend`: Plain PHP API mit PDO/MariaDB
- `db`: MariaDB mit automatischer Initialisierung aus SQL-Dateien

## Projektstruktur

- `docker-compose.yml` - Orchestrierung aller Services
- `.env.example` - Beispiel-Konfiguration
- `frontend/` - Angular-Projekt
- `backend/` - Plain-PHP-API
- `nginx/default.conf` - Reverse-Proxy-Konfiguration
- `database/init/` - SQL-Schema und Seed-Daten

## Voraussetzungen

- Docker Desktop (inkl. Docker Compose Plugin)

## Transportabilitaet

Die Initialdaten der Datenbank liegen als SQL-Dateien im Repository unter `database/init/`.

## Anforderungen an Bewerber

Die Aufgabe soll auf dem bestehenden Grundkonstrukt umgesetzt werden:

- Tiere bei einem Landwirt/Gruppe **ausstallen** koennen
- Tiere bei einem anderen Landwirt/Gruppe **einstallen** koennen
- Datenbankstruktur und Datenzugriffe sinnvoll **optimieren**
- Eine klare, gut benutzbare und saubere **Oberflaeche** erstellen

## Zusatzanforderungen (Extra-Punkte)

- Historisch nachvollziehen koennen, in welcher Gruppe ein Tier zu welchem Zeitpunkt war
- Tiere in einer separaten Liste vorauswaehlen und erst nach Abschluss gesammelt von Gruppe A nach Gruppe B umstallen
- Tiere als **tot** melden koennen
- Gewicht von Tieren anpassen koennen
- Gruppen abschliessen koennen

