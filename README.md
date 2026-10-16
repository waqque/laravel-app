# Учебный проект на Laravel (v1.0)

Основа веб-приложения на Laravel:
- Настройки в `.env` / `config/app.php` (`APP_KEY`, `Europe/Moscow`, `ru`, `APP_DEBUG=true`)
- Маршруты GET и POST в `routes/web.php`
- Контроллеры `HomeController` и `FeedbackController`
- Шаблоны Blade: базовый лейаут (`layouts/app.blade.php`), хедер (`partials/header.blade.php`), футер (`partials/footer.blade.php`), страницы
- Форма обратной связи с валидацией и сохранением данных в уникальный JSON-файл в `storage/app/submissions/`
- Таблица всех полученных данных на странице `/submissions`
