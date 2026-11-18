# Учебный проект на Laravel (v2.0)

## Задание 1 (v1.0)
- Настройки в `.env` / `config/app.php` (`APP_KEY`, `Europe/Moscow`, `ru`, `APP_DEBUG=true`)
- Маршруты GET/POST в `routes/web.php`, контроллеры `HomeController` и `FeedbackController`
- Шаблоны Blade: `layouts/app.blade.php`, `partials/header.blade.php`, `partials/footer.blade.php`
- Форма обратной связи с валидацией, сохранением в уникальный JSON-файл и выводом таблицы на `/submissions`

## Задание 2 (v2.0)
- **Модели и миграции**: `Post`, `Category`, `Tag`, `Comment`, `User`
- **Параметры моделей**: `$fillable`, `$casts`
- **Связи**: `BelongsTo`, `HasMany`, `BelongsToMany`, полиморфные связи `MorphTo` / `MorphMany`
- **Query Scopes**: `scopePublished()`, `scopePopular()`
- **SoftDeletes**: мягкое удаление и восстановление постов
- **Веб-контроллеры**: CRUD для статей (`/posts`) и добавление комментариев
- **JSON API (API Resource)**: `PostResource`, `CategoryResource`, `TagResource`, `CommentResource` на `/api/posts`
