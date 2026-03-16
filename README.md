# Testaufgabe - Docker Fullstack (Angular + PHP + Nginx + MariaDB)

Dieses Projekt ist eine saubere, komplett containerisierte Basis fuer eine Bewerber-Testaufgabe.
Alles laeuft in Docker: Frontend (Angular), Backend (Plain PHP), Reverse Proxy (Nginx) und Datenbank (MariaDB).

## Architektur

- `nginx`: zentraler Entry Point auf Port `80`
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

Die Initialdaten der Datenbank sind als SQL-Dateien im Repository enthalten.
Nach `docker compose up -d --build` steht dieselbe Ausgangssituation bereit.

