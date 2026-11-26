# Деплой сайта «Староверы Борисовщины» (`site-astro`) на VPS

## 1. Подготовка сервера (Ubuntu / Debian)
1. Установите Docker и Docker Compose:
   ```bash
   curl -fsSL https://get.docker.com | sh
   ```
2. Скопируйте каталог `site-astro` на сервер (например, в `/opt/starover-pomorec/site-astro`).
3. Создайте файл `.env` рядом с `docker-compose.yml`:
   ```env
   UMAMI_DB_PASSWORD=надёжный_пароль_бд
   UMAMI_APP_SECRET=случайная_строка_64_символа
   ```

## 2. Запуск контейнеров
```bash
cd /opt/starover-pomorec/site-astro
docker compose up -d --build
```
- Статический сайт с Nginx (301-редиректы из `legacyUrls` и `410 Gone` для удалённых файлов) запустится на порту `80`.
- Аналитика **Umami** будет доступна локально на `127.0.0.1:3000`.

## 3. Настройка HTTPS (Let's Encrypt / Reverse Proxy)
Рекомендуется поставить перед Docker-контейнерами системный Nginx или Caddy для автоматического TLS-сертификата:
- Основной домен `starover-pomorec.by` (и `www.starover-pomorec.by`) → проксировать на `http://127.0.0.1:80` (или перенести порт контейнера `web` на `127.0.0.1:8080:80`).
- Поддомен аналитики `analytics.starover-pomorec.by` → проксировать на `http://127.0.0.1:3000`.

После входа в Umami (`admin` / `umami` — сразу смените пароль!) создайте сайт `starover-pomorec.by`, скопируйте `websiteId` и обновите `src/config/site.ts`:
```ts
analytics: {
  umami: {
    enabled: true,
    websiteId: 'ВАШ_WEBSITE_ID',
    scriptUrl: 'https://analytics.starover-pomorec.by/script.js',
  },
},
```
Затем пересоберите контейнер: `docker compose up -d --build web`.

## 4. Редактирование контента без правки HTML (Sveltia CMS)
- Откройте `/admin/` в браузере (поддерживается работа с Git-репозиторием или локальной папкой через File System Access API в Chrome/Edge).
- Локально можно также запустить `npx @sveltia/cms-server` в каталоге `site-astro` и зайти на `http://localhost:4321/admin/`.
- Все коллекции (`pages`, `vesti`, `usopshie`, `ikons`, `kalendar`, `video`) редактируются в визуальном Markdown-редакторе и автоматически валидируются схемой Astro.
