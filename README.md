# Практическая работа №07

Учебный магазин на PHP, HTML и CSS. Главная страница получает название, подпись и преимущества из `dataset/pages.json`. Каталог показывает три тестовых товара.

## Запуск

Нужен PHP 8.1 или новее. Из корня репозитория выполните:

```bash
php -S 127.0.0.1:8000 -t public
```

Откройте http://127.0.0.1:8000.

## Маршруты

`public/index.php` передаёт запрос маршрутизатору. При запуске `src/bootstrap.php` читает таблицу маршрутов из `dataset/routes.csv`. Контроллеры вызывают `View`, который вставляет выбранный шаблон в общий `views/layout.php`.

| Метод и путь | Контроллер | Представление | Статус |
| --- | --- | --- | --- |
| GET / | `HomeController::index` | `home/index.php` | 200 |
| GET /catalog | `CatalogController::index` | `catalog/index.php` | 200 |
| GET /about | `HomeController::about` | `home/about.php` | 200 |
| GET /missing | `ErrorController::notFound` | `errors/404.php` | 404 |
| GET /unknown | `ErrorController::notFound` | `errors/404.php` | 404 |

## Проверка

Откройте пути из таблицы и сравните статусы в разделе «Сеть» инструментов разработчика. На главной проверьте три преимущества и логотип из `dataset/assets/shop-logo.svg`. На неизвестном адресе должна открыться страница с кнопкой перехода в каталог.
