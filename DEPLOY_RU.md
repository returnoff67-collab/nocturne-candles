# Инструкция по развёртыванию — candle_project (EUR + Русский сайт + Русская админка + Бренд «Ноктюрн» + Товары)

Архив: **`candle_project_deploy.zip`**. Файлы проекта **на верхнем уровне** (без вложенной
папки) — распаковывается **прямо в корень проектной папки** (`Сайт диффузоры`).

## Содержание
- Бренд **«Ноктюрн»** (Nocturne) + логотип (админ-панель и шапка сайта).
- Валюта **EUR**.
- Русская версия сайта + полностью русская админка.
- **40 товаров** (по 5 в каждой из 8 категорий) с вариантами, SKU, ценами, складом и фото.
- Доставка — **по Европе** (упоминания Беларуси удалены).

## Шаги (Windows cmd)

**1. Распакуйте архив прямо в папку `Сайт диффузоры`** (там, где `app`, `bootstrap`, `artisan`):
- Кликните правой кнопкой на `candle_project_deploy.zip` → **Распаковать здесь**.
- Файлы накроют существующие (Windows спросит «Заменить?» → **Да**).

**2. Запустите командную строку в этой папке:**
```
cd "D:\Я\К\Учеба\Сайт диффузоры"
```

**3. Проверьте ключевые файлы:**
```
dir lang\en\messages.php
dir lang\ru\messages.php
dir app\Http\Middleware\LocaleMiddleware.php
dir database\seeders\ProductSeeder.php
```

**4. Настройте .env** (если нет):
```
copy .env.example .env
php artisan key:generate
```

**5. Установите зависимости** (vendor/ и node_modules/ не в архиве):
```
composer install
npm install
npm run build
```

**6. Создайте symlink для загрузок (обязательно на Windows):**
```
php artisan storage:link
```
> Без этого логотип и фото товаров не отдадутся (403/404).

**7. Примените базу и исправления (важно для EUR + товары + бренд):**
```
php artisan migrate --force
php artisan db:seed --class=SettingsSeeder --force
php artisan db:seed --class=ProductSeeder --force
```
> `database\database.sqlite` уже идёт в архиве с валютами EUR, брендом и 40 товарами.
> Запуск сидёров гарантирует применение всех значений (сидер сам сбрасывает кэш).

**8. Очистите кэши:**
```
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

**9. Запустите сервер:**
```
php artisan serve --host=0.0.0.0 --port=8000
```

## Проверка (Ctrl+F5 в браузере)

1. **Каталог** — `http://localhost:8000/catalog` → 40 товаров, цены в **EUR**.
2. **Страница товара** — кликните товар → фото, цена, вариант, SKU.
3. **Бренд** — в шапке «Ноктюрн» + логотип.
4. **Доставка** — `http://localhost:8000/delivery` → «доставка по Европе».
5. **Русский сайт** — переключатель EN/RU или `http://localhost:8000/?locale=ru`.
6. **Админка** — `http://localhost:8000/manage-cnd-portal/login` («Войти»),
   логин `admin@example.com` / `ChangeMe123!`. Бренд в админке — «Ноктюрн» (без английского).
7. **Язык по умолчанию** — админка → Settings → Commerce → «Default Site Language».

## Если всё ещё не меняется
1. Перепроверьте шаги 3, 6 (storage:link) и 8 (очистка кэша).
2. Запустите шаги 7 (`db:seed`) — они применяют EUR, бренд и товары в БАЗЕ.
3. Сбросьте кэш браузера: **Ctrl+F5** / **Ctrl+Shift+R**.
4. Перезапустите сервер.
5. Лог ошибок: `storage\logs\laravel.log` — пришлите, если есть `local.ERROR`.
