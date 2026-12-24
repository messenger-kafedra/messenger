#!/usr/bin/env bash
set -euo pipefail

ENV_NAME="${1:-dev}"     # dev | prod
ACTION="${2:-apply}"     # apply | build-image | status | down

ROOT_DIR="$(cd "$(dirname "$0")" && pwd)"
BASE_DIR="$ROOT_DIR/$ENV_NAME"
PROD_SERVICES="shared app worker reverb scheduler frontend nginx"

if [ "$ACTION" = "build-image" ]; then
  echo "Building base PHP 8.3 and Node 24 images..."
  docker build -t messenger-php:8.3 "$ROOT_DIR/docker/php"
  docker build -t messenger-node:24 "$ROOT_DIR/docker/node"
  exit 0
fi

if [ "$ENV_NAME" = "dev" ]; then
  [ -f "$BASE_DIR/nodes.conf" ] || { echo "Missing $BASE_DIR/nodes.conf"; exit 1; }
  source "$BASE_DIR/nodes.conf"
  TARGET_SERVICES="$ACTIVE_SERVICES"
elif [ "$ENV_NAME" = "prod" ]; then
  TARGET_SERVICES="$PROD_SERVICES"
else
  echo "Unknown environment: $ENV_NAME (use dev or prod)"
  exit 1
fi

if [ -f "$BASE_DIR/app/.env" ]; then
  set -a
  source "$BASE_DIR/app/.env"
  set +a
fi

if [ "$ACTION" = "down" ]; then
  for svc in $(echo "$TARGET_SERVICES" | awk '{for (i=NF; i>=1; i--) printf "%s ", $i; print ""}'); do
    compose_file="$BASE_DIR/$svc/docker-compose.yml"
    [ -f "$compose_file" ] || continue
    echo "[$ENV_NAME] -> $svc (down)"
    docker compose -p "messenger_${ENV_NAME}_${svc}" -f "$compose_file" down --remove-orphans || true
  done
  exit 0
fi

for svc in $TARGET_SERVICES; do
  compose_file="$BASE_DIR/$svc/docker-compose.yml"
  [ -f "$compose_file" ] || continue
  echo "[$ENV_NAME] -> $svc ($ACTION)"
  case "$ACTION" in
    apply)
      docker compose -p "messenger_${ENV_NAME}_${svc}" -f "$compose_file" up -d --no-build --remove-orphans
      ;;
    status)
      docker compose -p "messenger_${ENV_NAME}_${svc}" -f "$compose_file" ps
      ;;
    *)
      echo "Unknown action: $ACTION"
      exit 1
      ;;
  esac
done

if [ "$ACTION" = "apply" ]; then
  APP_PATH="${APP_CODE_PATH:-}"
  if [ -n "$APP_PATH" ] && [ -f "$APP_PATH/artisan" ]; then
    if [ "$ENV_NAME" = "dev" ]; then
      docker exec dev_app php artisan config:clear || true
      docker exec dev_app php artisan queue:restart || true
    elif [ "$ENV_NAME" = "prod" ]; then
      docker exec prod_app php artisan config:cache || true
      docker exec prod_app php artisan route:cache || true
      docker exec prod_app php artisan queue:restart || true
    fi
  fi
fi
