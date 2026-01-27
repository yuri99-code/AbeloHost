# PHP Blog Test Task

Тестовое задание: простой блог на чистом PHP без использования фреймворков.

## Технологии

- PHP 8.1+
- MySQL 8
- Smarty
- Nginx
- Docker / Docker Compose
- SCSS (опционально)

## Функциональность

- Категории и статьи
- Статья может принадлежать одной или нескольким категориям
- Просмотры статей
- Главная страница:
    - вывод категорий с последними 3 статьями
- Страница категории:
    - список статей
    - сортировка (по дате / по просмотрам)
    - пагинация
- Страница статьи:
    - полное содержимое
    - блок из 3 похожих статей

## Структура проекта

- `public/` — публичная директория
- `app/` — бизнес-логика (MVC)
- `templates/` — Smarty шаблоны
- `var/` — кеш и скомпилированные шаблоны Smarty
- `docker/` — Docker конфигурация

## Установка и запуск

### 1. Клонировать проект

```bash
git clone <repository>
cd project-root
```

### 2. Установить зависимости

```bash
npm install
composer install
```

### 3. Запустить docker

```bash
docker-compose up -d
```

### 4. Запустить seeder

```bash
docker-compose run php php seed.php
```

Сайт доступен по http://localhost:8080

## 🛠 phpMyAdmin

phpMyAdmin доступен по адресу:

http://localhost:8081

Данные входа:

- Server: mysql
- User: blog
- Password: blog
