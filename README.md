# SeedFlow (Laravel-пакет)

SeedFlow — пакет для управления сидерами как миграциями: **учет выполненных**, **строгий порядок**, **env-aware**, **rollback**.

## Требования

- PHP 8.2+
- Laravel 10/11

## Установка (из git через Composer)

Добавьте репозиторий и пакет в `composer.json` вашего Laravel-проекта:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "git@github.com:bitcasterx/seed-flow.git"
    }
  ],
  "require": {
    "webed/seed-flow": "*"
  }
}
```

Далее:

```bash
composer update webed/seed-flow
```

Service Provider подключится автоматически (Laravel package auto-discovery).

## Структура

В приложении будут использоваться директории:

- `database/seeders/SeedFlow/dev/`
- `database/seeders/SeedFlow/test/`
- `database/seeders/SeedFlow/stage/`
- `database/seeders/SeedFlow/prod/`

## Миграция таблицы учета

Таблица учета создается **обычной миграцией Laravel**. После установки пакета выполните:

```bash
php artisan migrate
```

Будет создана таблица:

- `webed_processed_seeders` (`id`, `seeder`, `env`, `processed_at`)

## Команды

### `php artisan webed:seedflow:make <name> --env=dev,stage`

Создает новый сидер(ы) по аналогии с миграциями:

- путь: `database/seeders/SeedFlow/{env}/`
- имя файла: `timestamp_name.php`
- класс: отдельный для каждого env, с методами `up()` и `down()`

### `php artisan webed:seedflow:seed [--env=dev]`

Запускает сидеры выбранной среды (по умолчанию берется из `APP_ENV`), **только те, которые еще не были выполнены**.

Если в таблице учета обнаружены записи другой среды (например, после импорта базы), выполнение **заблокировано** и требует явного флага:

- `--force`

Пример вывода:

`2025_01_01_000001_create_roles_seeder ..... ok`

### `php artisan webed:seedflow:rollback [--env=dev] [--steps=3]`

Откатывает последние N сидеров текущей среды.

Rollback **возможен только внутри одной env**. Если в таблице есть сидеры другой среды → ошибка.

Rollback вызывает `down()` и удаляет запись из `webed_processed_seeders`.

