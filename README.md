# Messenger — README (Backend & Frontend)

Стек проекта:

* **Backend:** PHP 8.3 (FPM), Laravel 12, Composer 2+, кэш и очереди на драйвере `database` (лимит кэша в БД — **350 МБ**), WebSocket через **Laravel Reverb**.
* **Frontend:** Node.js 24, установка зависимостей строго по lock-файлу (`npm ci` / `pnpm install --frozen-lockfile` / `yarn install --frozen-lockfile`).
* **Инфраструктура:** PostgreSQL 15 Alpine, Nginx, Mailpit (`dev`), SMTP (`prod`), HTTPS/TLS (`prod`), Docker Compose.

---

## 1. Подготовка хоста: Linux, macOS, Windows

### Linux (Arch / Ubuntu / Debian)

1. Установите **Docker Engine + Docker Compose v2** (`docker compose`) и **Git**.
2. Проверьте, что пользователь входит в группу `docker` (или запускайте команды с `sudo` при необходимости):
```bash
sudo usermod -aG docker "$USER"
newgrp docker

```


3. Проверьте занятые порты (`80`, `443`, `8080`, `5173`, `8025` и др.):
```bash
ss -tulpn

```



### macOS

1. Установите **Docker Desktop** (включает `docker compose` и CLI) и **Homebrew** / **Git**.
2. Запустите **Docker Desktop** и дождитесь статуса `Engine running`.
3. В **Docker Desktop → Settings → Resources** выделите достаточно CPU/RAM (минимум 4 ГБ ОЗУ для БД, PHP-FPM, Reverb, воркеров и сборки фронта).
4. Для проверки занятых портов используйте:
```bash
lsof -iTCP -sTCP:LISTEN

```



### Windows (Windows 10 / 11)

1. Установите **Docker Desktop** с включённым бэкендом **WSL 2** (`WSL 2 based engine` в настройках Docker Desktop).
2. Установите дистрибутив Linux в WSL 2 (например, Ubuntu) и **Git**.
3. **Важно:** храните и запускайте репозиторий и тома внутри файловой системы WSL 2 (например, `~/messenger-infra` и `/opt/messenger`), а не на диске `C:\...` через `/mnt/c/...` — это заметно ускоряет работу PHP-FPM, Composer и `npm ci` / Vite.
4. Все команды ниже выполняйте в терминале **WSL 2**. Проверку портов в PowerShell можно выполнить командой:
```powershell
Get-NetTCPConnection -State Listen

```



---

## 2. Структура проекта и путей

```text
~/messenger-infra/
├── docker/
│   ├── php/Dockerfile          # PHP 8.3 FPM + расширения + Composer 2+
│   └── node/Dockerfile         # Node.js 24
├── dev/                        # Динамический dev-контур (HTTP, Mailpit)
├── prod/                       # Зафиксированный prod-контур (HTTPS/TLS, SMTP)
└── deploy.sh

/opt/messenger/
├── dev/
│   ├── src/                    # Код бэкенда (Laravel 12)
│   └── frontend/               # Код фронтенда (Node 24)
└── prod/
    ├── src/                    # Код бэкенда (Laravel 12)
    └── frontend/               # Код фронтенда (Node 24)

```

---

## 3. Поднятие окружения и запуск сервисов

### Шаг 1. Создание директорий и сборка базовых образов

```bash
mkdir -p ~/messenger-infra/{docker/php,docker/node} \
  ~/messenger-infra/dev/{shared,app,worker,worker-extra,reverb,scheduler,nginx/certs,mailpit,frontend} \
  ~/messenger-infra/prod/{shared,app,worker,reverb,scheduler,frontend,nginx/certs}

sudo mkdir -p /opt/messenger/{dev,prod}/{src/public,frontend}
sudo chown -R "$USER":"$USER" /opt/messenger

chmod +x ~/messenger-infra/deploy.sh
~/messenger-infra/deploy.sh dev build-image

```

### Шаг 2. Запуск `dev`-контура

```bash
~/messenger-infra/deploy.sh dev apply
~/messenger-infra/deploy.sh dev status

```

По умолчанию в `dev` поднимаются:

* `dev_postgres` (`postgres:15-alpine`) — порт `5432` внутри Docker-сети
* `dev_app` (`PHP 8.3 FPM`)
* `dev_worker` (`queue:work`)
* `dev_reverb` (`reverb:start`)
* `dev_scheduler` (`schedule:run`)
* `dev_nginx` (HTTP) — `http://localhost:8080`
* `dev_mailpit` (перехват писем на `1025`, веб-интерфейс) — `http://localhost:8025`
* `dev_frontend` (`Node 24`) — `http://localhost:5173`

### Шаг 3. Запуск `prod`-контура

Перед запуском `prod` проверьте сертификаты в `~/messenger-infra/prod/nginx/certs/` (`server.crt` и `server.key`) и параметры `SMTP_*` / `DB_*` / `REVERB_*`:

```bash
~/messenger-infra/deploy.sh prod apply
~/messenger-infra/deploy.sh prod status

```

---

## 4. Остановка окружения

```bash
# Остановка dev
~/messenger-infra/deploy.sh dev down

# Остановка prod
~/messenger-infra/deploy.sh prod down

```

---

## 5. Частые проблемы и диагностика

* **Конфликт портов на хосте (`address already in use`):** проверьте занятые порты (`ss -tulpn` на Linux, `lsof -iTCP -sTCP:LISTEN` на macOS, `Get-NetTCPConnection -State Listen` в PowerShell на Windows). Освободите порт или измените внешний порт в соответствующем `docker-compose.yml` и `.env`.
* **Ошибка при удалении сети (`network ... has active endpoints`):** используйте остановку контура целиком (`./deploy.sh dev down`).
* **Проверка БД и логов:**
```bash
docker exec dev_postgres pg_isready -U dev_user -d messenger_dev
docker logs -f dev_worker
docker logs -f dev_reverb
docker logs -f dev_frontend

```