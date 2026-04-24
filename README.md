# Docker учебный проект: сайт + CRUD таблицы

## Что внутри
- 3 страницы в шапке:
  - Главная
  - О нас
  - Контакты
- 2 отдельные таблицы с CRUD:
  - Преподаватели
  - Студенты
- Стек:
  - Docker
  - Apache
  - PHP 8.4
  - MySQL 8.4

## Как запустить
```bash
docker compose down -v
docker compose up -d --build
```

Открыть в браузере:
```text
http://localhost:8080
```

## Если проект не открывается
Посмотреть контейнеры:
```bash
docker compose ps
```

Посмотреть логи:
```bash
docker compose logs -f
```

## Структура
- `app/index.php` — Главная
- `app/about.php` — О нас
- `app/contacts.php` — Контакты
- `app/teachers.php` — таблица преподавателей
- `app/students.php` — таблица студентов
- `docker/mysql/init/01-init.sql` — база данных и стартовые данные
