# 🐾 Питомцы рядом — Система приюта животных

Веб-приложение для поиска дома питомцам и управления приютом животных.

## 🚀 Функциональность

### Для посетителей:
- 📋 Просмотр карточек питомцев
- 🔍 Поиск и фильтрация по типу, возрасту
- 📝 Подача заявок на adoption
- 📱 Адаптивный дизайн
- 🌙 Тёмная/светлая тема

### Для администраторов:
- 👤 Система авторизации
- ➕ Добавление/редактирование/удаление питомцев
- 📊 Просмотр истории заявок
- ⚙️ Управление контентом

## 🛠 Технологии

- **Frontend:** HTML5, CSS3 (Grid/Flexbox), JavaScript (ES6+)
- **Backend:** PHP 7.4+, MySQL
- **Архитектура:** MVC Pattern
- **Дополнительно:** AJAX, PDO, Sessions

## 📦 Установка

### Требования:
- PHP 7.4+
- MySQL 5.7+
- Веб-сервер (Apache/Nginx)

### Шаги установки:

1. **Скопируйте проект в папку веб-сервера:**
   ```bash
   # Для XAMPP
   C:\xampp\htdocs\pets_shelter_project\

Настройте базу данных:

    Запустите MySQL

    Импортируйте дамп: pets_shelter.sql

    Или измените настройки в config/database.php

Откройте в браузере:
text

http://localhost/pets_shelter_project

Автоматическая установка:

База данных и таблицы создаются автоматически при первом запуске.
🔐 Доступ к админ-панели

Тестовые данные:

    Логин: admin

    Пароль: admin123

🗃 Структура базы данных
Таблица pets:

    id, name, type, age, description, image_url, added_date, is_active

Таблица submissions:

    id, pet_id, customer_name, phone, message, submission_date, status

Таблица users:

    id, username, password, role, created_at

📁 Структура проекта
text

pets_shelter_project/
├── index.php
├── config/
│   └── database.php
├── models/
│   ├── Pet.php
│   └── Submission.php
├── controllers/
│   └── PetController.php
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── sidebar.php
│   └── pets_grid.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── app.js
├── pets_shelter.sql
└── README.md

🎨 Особенности дизайна

    Тёмная тема OLED с переключением

    Адаптивный дизайн для всех устройств

    Плавные анимации и переходы

    Доступность (ARIA-атрибуты)

🔧 API Endpoints
POST запросы:

    action=add_submission - Добавить заявку

    action=add_pet - Добавить питомца (админ)

    action=update_pet - Обновить питомца (админ)

    action=delete_pet - Удалить питомца (админ)

    action=login - Авторизация

👥 Разработчики

    Даниил Корецкий — Backend, архитектура

    Михаил Чадов — Frontend, дизайн

📄 Лицензия

MIT License
