# SeedFlow

[Русский](README.md) | English

SeedFlow is a Laravel package that manages seeders **like migrations**: strict execution order, processed tracking, environment-aware runs, and rollback.

## Why this package?

In many projects, **stage/test/prod** databases are large and production-like. Onboarding a new developer often requires either:

- **pulling a full database dump** locally (slow, heavy, sometimes impossible), or
- **connecting to a remote environment**, which increases the risk of impacting stability and/or **causing a data leak**.

This is not only inconvenient — it introduces **serious security and confidentiality risks**.

Not having seeders in a project is an **anti-pattern**: it slows down onboarding and makes environments harder to reproduce.

SeedFlow helps you build development and testing on **artificial datasets**:

- smaller data volumes, but designed to **cover real testing scenarios**;
- “convenient” rules in non-prod data (e.g. **one password for all users**, emails like `user@email.ru`);
- environment-specific seeders (e.g. **test**) so you don’t have to recreate the same setup in every test suite.

## Quick start

```bash
composer config repositories.seed-flow vcs git@github.com:bitcasterx/seed-flow.git
composer require webed/seed-flow:^1.0
php artisan migrate
php artisan webed:seedflow:make create_roles_seeder --env=dev
php artisan webed:seedflow:seed --env=dev
```

## Commands

- Create a seeder:

```bash
php artisan webed:seedflow:make <name> --env=dev,stage
```

- Run seeders:

```bash
php artisan webed:seedflow:seed [--env=dev] [--force]
```

If processed seeders from other environments exist (e.g. database import), the command is blocked unless `--force` is provided.

- Rollback last N seeders (current env only):

```bash
php artisan webed:seedflow:rollback [--env=dev] [--steps=3]
```

Rollback is **only allowed when the processed table contains seeders from a single env**.

