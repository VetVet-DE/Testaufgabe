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

## Schnellstart

1. Konfiguration kopieren:

   ```bash
   cp .env.example .env
   ```

   Unter PowerShell alternativ:

   ```powershell
   Copy-Item .env.example .env
   ```

2. Container bauen und starten:

   ```bash
   docker compose up -d --build
   ```

3. Anwendung oeffnen:
   - Frontend ueber Nginx: [http://127.0.0.1:8080](http://127.0.0.1:8080)
   - API Health: [http://127.0.0.1:8080/api/health](http://127.0.0.1:8080/api/health)
   - API Items: [http://127.0.0.1:8080/api/items](http://127.0.0.1:8080/api/items)

Hinweis: Falls `localhost` auf deinem System auf einen anderen lokalen Webserver zeigt,
nutze immer `127.0.0.1`.

## Datenbank-Initialisierung

Beim **ersten** Start eines neuen DB-Volumes werden automatisch ausgefuehrt:

- `database/init/001_schema.sql`
- `database/init/002_seed.sql`

Damit ist ein reproduzierbarer Ausgangszustand fuer Bewerber sichergestellt.

## Reset fuer neue Bewerberrunde

Kompletter Reset inkl. Datenbank:

```bash
docker compose down -v
docker compose up -d --build
```

## Hilfreiche Befehle

- Logs aller Services:

  ```bash
  docker compose logs -f
  ```

- Nur API-Logs:

  ```bash
  docker compose logs -f backend
  ```

- Laufende Services:

  ```bash
  docker compose ps
  ```

## Transportabilitaet

Fuer den Transfer an andere Personen reicht der komplette Projektordner.
Die Initialdaten der Datenbank sind als SQL-Dateien im Repository enthalten.
Nach `docker compose up -d --build` steht dieselbe Ausgangssituation bereit.

