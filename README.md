# Laravel Todo API + Frontend

Простой проект Todo List на Laravel с REST API и фронтендом на Blade.

## Установка

1. Клонируем репозиторий:
git clone https://github.com/username/laravel-todo.git
cd laravel-todo

2. Устанавливаем зависимости:
composer install

3. Создаём файл окружения:
cp .env.example .env

4. Генерируем ключ приложения:
php artisan key:generate

5. Настраиваем базу данных в .env:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_db
DB_USERNAME=root
DB_PASSWORD=secret

6. Выполняем миграции:
php artisan migrate

7. Запускаем локальный сервер:
php artisan serve --host=0.0.0.0 --port=8000

8. Открываем браузер:
http://127.0.0.1:8000

## API

Метод | URL | Описание
GET   | /api/todo/gets       | Получить все задачи
GET   | /api/todo/get/{id}   | Получить задачу по id
POST  | /api/todo/store      | Создать новую задачу
PUT   | /api/todo/update/{id}| Обновить задачу
DELETE| /api/todo/delete/{id}| Удалить задачу

## Фронтенд

- Blade-шаблон: resources/views/tasks.blade.php
- Поддерживает:
  - просмотр задач
  - добавление задач
  - удаление задач

## Важное

- Не загружать .env в репозиторий.
- Для работы приложения нужна созданная база данных и корректные настройки в .env.
