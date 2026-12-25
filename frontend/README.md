# Messenger Frontend

Клиентская часть мессенджера на Vue 3, TypeScript, Vite, Pinia и Tailwind CSS.

## Требования

- Node.js 24
- npm

## Переменные окружения

Скопируйте `.env.example` в `.env`:

```env
VITE_API_BASE_URL=http://localhost:8080/api
```

Переменная используется в `src/shared/api/http.ts` как базовый адрес API.

Файл `.env` не попадает в git.

## Запуск

```bash
npm install
npm run dev
```

Приложение откроется на `http://localhost:5173`.

Для работы регистрации и входа backend API должен быть запущен и доступен по адресу из `VITE_API_BASE_URL`.

## Скрипты

```bash
npm run build
npm run type-check
npm run lint
npm run format
```
