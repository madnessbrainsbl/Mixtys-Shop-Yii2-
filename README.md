# Mixtys Shop (Yii2)

Интернет-магазин на Yii2 с каталогом товаров, корзиной, оформлением заказа и интеграциями (МойСклад, YooKassa). Проект ориентирован на русскоязычный рынок.

В проекте используются PHP (Yii2), MySQL, Composer и ряд интеграций: локализация URL, почтовая отправка, платёжный шлюз, обмен товарами/остатками.

## Возможности
- Каталог товаров с фильтрами по категориям, цветам, размерам, брендам
- Страницы брендов и лукбуков (looks)
- Карточка товара с галереей изображений
- Корзина, wishlist, оформление заказа (checkout)
- Кабинет пользователя (регистрация/авторизация, история, отзывы, возвраты)
- Интеграция с МойСклад (загрузка товаров/остатков)
- Оплата через YooKassa
- Отправка почты через SMTP (SwiftMailer)
- Локализация URL (codemix/yii2-localeurls)

## Технологии
- PHP >= 5.6
- Yii2 ~2.0.14 (Bootstrap, SwiftMailer, AuthClient)
- MySQL
- Composer (vendor пакеты)
- GuzzleHttp, PhpSpreadsheet, интеграции МойСклад/YooKassa, и др.

Основные зависимости смотрите в `composer.json`.

## Структура проекта
```
index.php                # Точка входа веб-приложения
.htaccess                # Переписывание URL под Yii2
yii                      # Консольный вход (yii console)
app/
  config/                # Конфиги web/console и локальные переопределения
  controllers/           # Контроллеры (Shop, Cart, Checkout, Order, …)
  models/                # Модели (Products, Orders, Sizes, Colors, …)
  views/                 # Представления (shop, cart, checkout, wishlist, …)
  bolt/                  # Кастомные компоненты/настройки (psr-4: yii\\bolt\\)
assets/                  # Публичные ассеты (runtime билды)
uploads/                 # Загружаемые файлы/изображения
vendor/                  # Composer зависимости
web/                     # Вспомогательные скрипты загрузки (upload-image)
```

## Быстрый старт (локально)
1) Требования
- PHP 7.4+ (рекомендуется) или 5.6+ (как в текущем проекте)
- Composer
- MySQL 5.7+/8.0+
- Веб-сервер с поддержкой переписывания URL (Apache/Nginx)

2) Установка зависимостей
```
composer install
```

3) Настройка базы данных
- Создайте БД (например, `mixtys_local`).
- Импортируйте структуру/данные из доступного дампа (в репозитории миграции отсутствуют).

4) Локальные конфиги (не коммитить)
Создайте файлы в `app/config/`:

app/config/params-local.php
```
<?php
return [
  'moysklad.token' => getenv('MOYSKLAD_TOKEN') ?: '',
  'moysklad.checkKey' => getenv('MOYSKLAD_CHECK_KEY') ?: '',
  'yookassa.shopId' => getenv('YOOKASSA_SHOP_ID') ?: '',
  'yookassa.secretKey' => getenv('YOOKASSA_SECRET_KEY') ?: '',
];
```

app/config/web-local.php
```
<?php
return [
  'components' => [
    'db' => [
      'dsn' => 'mysql:host=localhost;dbname={{DB_NAME}}',
      'username' => '{{DB_USER}}',
      'password' => '{{DB_PASSWORD}}',
      'charset' => 'utf8',
    ],
    'request' => [
      'cookieValidationKey' => '{{RANDOM_SECRET}}',
      'enableCsrfValidation' => true,
    ],
    'mailer' => [
      'useFileTransport' => true, // в dev не отправлять письма
    ],
  ],
];
```

app/config/console-local.php
```
<?php
return [
  'components' => [
    'db' => [
      'dsn' => 'mysql:host=localhost;dbname={{DB_NAME}}',
      'username' => '{{DB_USER}}',
      'password' => '{{DB_PASSWORD}}',
      'charset' => 'utf8',
    ],
  ],
  'params' => [
    'moysklad' => getenv('MOYSKLAD_TOKEN') ?: '',
  ],
];
```

Можно хранить секреты в .env:
```
MOYSKLAD_TOKEN=...
MOYSKLAD_CHECK_KEY=...
YOOKASSA_SHOP_ID=...
YOOKASSA_SECRET_KEY=...
DB_NAME=...
DB_USER=...
DB_PASSWORD=...
```

5) Права на директории
Сделайте доступными для записи:
- `assets/`
- `uploads/`
- `runtime/` (если есть)

6) Настройка веб-сервера
- Apache: .htaccess уже настроен на роутинг всех запросов в `index.php`.
- Nginx (пример):
```
location / {
  try_files $uri $uri/ /index.php?$query_string;
}
```

7) Запуск (dev)
- Рекомендуется настроить Apache/Nginx.
- Вариант с встроенным сервером PHP (для отладки):
```
php -S 127.0.0.1:8000 -t .
```

## Интеграции
- МойСклад: HTTP-клиент для API, пример действий — `OrderController::actionTestMoysklad()`
- YooKassa: редиректная оплата (Client API)
- Почта: SMTP через SwiftMailer

## Полезные контроллеры
- `ShopController` — список/поиск/карточка товара
- `CartController`, `CheckoutController`, `WishlistController`
- `OrderController` — создание заказа, оплата, success-страница
- `MoyskladController` — действия по обмену с МойСклад

## Рекомендации по безопасности (важно)
- Перенесите все секреты (ключи, токены, пароли) в `params-local.php` и/или переменные окружения. Не храните реальные значения в VCS.
- Перед публикацией в GitHub обязательно:
  - Смените (rotate) все ключи/пароли, которые попадали в репозиторий ранее
  - Убедитесь, что `vendor/`, `uploads/`, `runtime/`, `.env`, `app/config/*-local.php` добавлены в `.gitignore`
  - Отключите `YII_DEBUG` и `YII_ENV=prod` на бою

Пример `.gitignore`:
```
/vendor/
/uploads/
/runtime/
/.env
app/config/*-local.php
composer.lock
```

## Лицензия
Уточните лицензию проекта (по умолчанию — частный/проприетарный).

