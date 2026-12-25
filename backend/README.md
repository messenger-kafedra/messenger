# Messenger — бэкенд

Серверная часть мессенджера. Отвечает за регистрацию, вход, редактирование профиля и управление сессиями.

## Стек

PHP 8.3, Laravel 12, Laravel Sanctum, PostgreSQL 15, Nginx и Docker Compose.

## Первый запуск Laravel

Запустите `dev_app`, `dev_postgres` и `dev_nginx` по [инструкции в корне проекта](../README.md).

1. Если в папке `backend` нет файла `.env`, скопируйте `.env.example` и назовите копию `.env`.

2. В `backend/.env` укажите настройки PostgreSQL. Имя базы, логин и пароль возьмите из настроек контейнера `dev_postgres`.

   ```dotenv
   DB_CONNECTION=pgsql
   DB_HOST=postgres
   DB_PORT=5432
   DB_DATABASE=имя_базы
   DB_USERNAME=логин
   DB_PASSWORD=пароль
   ```

3. Установите зависимости.

   ```bash
   docker exec dev_app composer install
   ```

4. Если `APP_KEY` в `.env` пустой, создайте ключ приложения.

   ```bash
   docker exec dev_app php artisan key:generate
   ```

5. Создайте таблицы в базе данных.

   ```bash
   docker exec dev_app php artisan migrate
   ```
