# Блог на PHP + Smarty + MySQL

Простой блог с категориями и статьями без фреймворков.

## Стек

- PHP 8.1+ (в Docker используется 8.2)
- MySQL 8.0
- Smarty 5
- SCSS (собирается через scssphp)
- Docker Compose

## Запуск в Docker

```bash
docker compose up -d --build
docker compose exec web php bin/seed.php
```

Сайт откроется на http://localhost:8080. Другой порт можно задать так: `APP_PORT=8090 docker compose up -d`.

Сидер очищает таблицы и заполняет их заново. Для статей он генерирует картинки в `public/uploads`.

Код копируется в образ, поэтому после изменений нужно повторить `docker compose up -d --build`.

Полностью удалить окружение вместе с данными: `docker compose down -v`.

## Запуск без Docker

Нужны PHP 8.1+ с `pdo_mysql`, Composer и MySQL 8.

```bash
composer install
mysql -u blog -p blog < database/schema.sql
php bin/scss.php
php bin/seed.php
php -S localhost:8080 -t public
```

Параметры подключения берутся из переменных `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`. Значения по умолчанию лежат в `config/config.php`.

## Структура

```
assets/scss/       стили
bin/               консольные скрипты: сидер и сборка стилей
config/            настройки
database/          схема и данные для сидера
docker/            Dockerfile и конфиг Apache
public/            точка входа и статика
src/Controller/    обработчики страниц
src/Repository/    SQL-запросы
src/Http/          роутер и 404
templates/         шаблоны Smarty
```

## Решения

- Категории и статьи связаны через таблицу `category_post`, так как у статьи может быть несколько категорий.
- Три последние статьи для всех категорий на главной выбираются одним запросом с `ROW_NUMBER()`, без запроса на каждую категорию.
- Похожие статьи — это статьи с общими категориями. Чем больше совпадений, тем выше, при равенстве идут более новые.
- Сортировка задана через enum `PostSort`, поэтому в `ORDER BY` не попадают данные из запроса.
- Вывод в шаблонах экранируется по умолчанию.
- Счётчик увеличивается при каждом открытии статьи, уникальность посетителей не учитывается.
