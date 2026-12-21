# Поднятие окружения Messenger (Linux, macOS, Windows)

Инструкция описывает подготовку хоста, сборку базовых образов и запуск контуров `dev` и `prod` через Docker Compose.

---

## 1. Подготовка ОС

### Linux

1. Установите **Docker Engine**, плагин **Docker Compose v2** (`docker compose`), `git` и `openssl`.
2. Добавьте текущего пользователя в группу `docker` и переоткройте сессию:
```bash
sudo usermod -aG docker "$USER"
newgrp docker

```


3. Проверьте занятые порты, чтобы избежать конфликтов (`address already in use`):
```bash
ss -tulpn

```



### macOS

1. Установите **Docker Desktop** и `git` (через Homebrew или установщик).
2. Запустите **Docker Desktop** и дождитесь статуса `Engine running`.
3. В настройках Docker Desktop выделите достаточно ресурсов (рекомендуется от 4 ГБ ОЗУ).
4. Для проверки занятых портов используйте:
```bash
lsof -iTCP -sTCP:LISTEN

```



### Windows

1. Установите **Docker Desktop** с включенным бэкендом **WSL 2** и установите дистрибутив Linux (например, Ubuntu) в WSL 2.
2. Работайте внутри файловой системы WSL 2 (например, `~/messenger-infra` и `/opt/messenger`), а не через `/mnt/c/...` — это заметно ускоряет ввод-вывод Docker.
3. Проверку занятых портов в PowerShell можно выполнить командой:
```powershell
Get-NetTCPConnection -State Listen

```



---

## 2. Подготовка каталогов и прав

Создайте рабочие папки для инфраструктуры, кода приложений и сертификатов:

```bash
mkdir -p ~/messenger-infra/{docker/php,docker/node} \
  ~/messenger-infra/dev/{shared,app,worker,worker-extra,reverb,scheduler,nginx/certs,mailpit,frontend} \
  ~/messenger-infra/prod/{shared,app,worker,reverb,scheduler,frontend,nginx/certs}

sudo mkdir -p /opt/messenger/{dev,prod}/{src/public,frontend}
sudo chown -R "$USER":"$USER" /opt/messenger

```

### TLS-сертификаты для `prod`

Для запуска `prod` по HTTPS/TLS в `~/messenger-infra/prod/nginx/certs/` должны лежать `server.crt` и `server.key` (в Git их коммитить не нужно). Для локального теста можно сгенерировать временный самоподписанный сертификат:

```bash
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout ~/messenger-infra/prod/nginx/certs/server.key \
  -out ~/messenger-infra/prod/nginx/certs/server.crt \
  -subj "/CN=localhost"

```

---

## 3. Сборка образов и запуск окружений

Убедитесь, что конфиги и скрипт `~/messenger-infra/deploy.sh` размещены на своих местах и скрипт исполняемый:

```bash
chmod +x ~/messenger-infra/deploy.sh

```

### Сборка образов PHP 8.3 и Node.js 24

```bash
~/messenger-infra/deploy.sh dev build-image

```

### Запуск `dev` (динамический состав через `nodes.conf`, HTTP, Mailpit)

```bash
~/messenger-infra/deploy.sh dev apply
~/messenger-infra/deploy.sh dev status

```

Стандартные порты в `dev`:

* `nginx` — `8080`
* `mailpit` (веб-интерфейс) — `8025`
* `frontend` — `5173`

### Запуск `prod` (зафиксированный состав, HTTPS/TLS, без Mailpit)

Перед запуском заполните реальные значения в `~/messenger-infra/prod/shared/.env`, `~/messenger-infra/prod/app/.env` и `~/messenger-infra/prod/frontend/.env`:

```bash
~/messenger-infra/deploy.sh prod apply
~/messenger-infra/deploy.sh prod status

```

Стандартные порты в `prod`: `80` и `443`.

---

## 4. Остановка и устранение конфликтов

```bash
# Остановка dev
~/messenger-infra/deploy.sh dev down

# Остановка prod
~/messenger-infra/deploy.sh prod down

```

Если при запуске возникает ошибка занятого порта (`address already in use`), освободите нужный порт на хосте или измените внешний порт в соответствующем `docker-compose.yml` и `.env`, после чего повторно выполните `apply`.