# Реактор Обучение

Простое PHP 8 + MySQL web-приложение для внутреннего обучения сотрудников автосервиса «Реактор». Backend-фреймворки не используются.

## Структура

```text
app/
  functions/    функции БД, авторизации, безопасности и выборок
  components/   общие части интерфейса
  pages/        страницы сотрудника
  admin/        страницы администратора
assets/
  css/
  js/
  img/
  uploads/
database/
  reactor_courses.sql
index.php
```

## Запуск

1. Создайте MySQL-базу и импортируйте `database/reactor_courses.sql`.
2. Проверьте подключение в `app/functions/config.php`.
3. Откройте проект через OpenServer/Apache/Nginx.

Демо-доступ:

- Администратор: `admin@reactor.local` / `password`
- Сотрудник: `ivanov@reactor.local` / `password`

## Возможности

- Авторизация, session auth, CSRF, XSS escaping, PDO prepared statements.
- Рабочий стол сотрудника, материалы, курсы, тесты, аналитика, профиль.
- Админка для пользователей, курсов, материалов и тестов.
- Светлая и темная тема, адаптивная верстка, toast, вкладки, timer, canvas charts.
