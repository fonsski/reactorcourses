CREATE DATABASE IF NOT EXISTS reactor_courses CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE reactor_courses;

DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS test_results;
DROP TABLE IF EXISTS answers;
DROP TABLE IF EXISTS questions;
DROP TABLE IF EXISTS tests;
DROP TABLE IF EXISTS user_courses;
DROP TABLE IF EXISTS course_materials;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255)
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(160) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(40),
    position VARCHAR(120),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(180) NOT NULL,
    description TEXT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE course_materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    content TEXT,
    file_path VARCHAR(255),
    sort_order INT NOT NULL DEFAULT 100,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE user_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    status ENUM('active','completed','cancelled') NOT NULL DEFAULT 'active',
    progress INT NOT NULL DEFAULT 0,
    started_at DATETIME,
    completed_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT,
    time_limit INT NOT NULL DEFAULT 20,
    passing_score INT NOT NULL DEFAULT 70,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    test_id INT NOT NULL,
    question_text TEXT NOT NULL,
    question_type ENUM('single','multiple') NOT NULL DEFAULT 'single',
    FOREIGN KEY (test_id) REFERENCES tests(id) ON DELETE CASCADE
);

CREATE TABLE answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    answer_text VARCHAR(255) NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);

CREATE TABLE test_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    test_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    passed TINYINT(1) NOT NULL,
    started_at DATETIME,
    completed_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (test_id) REFERENCES tests(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO roles (id, name, description) VALUES
(1, 'admin', 'Администратор системы'),
(2, 'employee', 'Сотрудник автосервиса');

INSERT INTO users (id, role_id, username, name, email, password, phone, position, is_active, created_at, updated_at) VALUES
(1, 1, 'admin', 'Администратор Реактор', 'admin@reactor.local', '$2y$12$rtQDNIpV3UJ2lQcwc8P9suVc0xxG7/RHx/Sa0HCjUWopsOs.91Dpa', '+7 3812 000-001', 'Руководитель обучения', 1, NOW(), NOW()),
(2, 2, 'ivanov', 'Иван Иванов', 'ivanov@reactor.local', '$2y$12$rtQDNIpV3UJ2lQcwc8P9suVc0xxG7/RHx/Sa0HCjUWopsOs.91Dpa', '+7 3812 000-002', 'Автомеханик', 1, NOW(), NOW()),
(3, 2, 'petrova', 'Анна Петрова', 'petrova@reactor.local', '$2y$12$rtQDNIpV3UJ2lQcwc8P9suVc0xxG7/RHx/Sa0HCjUWopsOs.91Dpa', '+7 3812 000-003', 'Мастер-приемщик', 1, NOW(), NOW());

INSERT INTO categories (id, name, description) VALUES
(1, 'Диагностика автомобилей', 'Работа со сканерами, кодами ошибок и диагностическими картами'),
(2, 'Техническое обслуживание', 'Регламенты ТО, жидкости, фильтры и контроль качества'),
(3, 'Автоэлектрика', 'Электросхемы, датчики, цепи питания и измерения'),
(4, 'Техника безопасности', 'Безопасная работа в сервисной зоне'),
(5, 'Клиентский сервис', 'Коммуникации, стандарты приема и выдачи автомобиля'),
(6, 'Внутренние регламенты', 'Процессы компании, чек-листы и отчетность');

INSERT INTO courses (id, category_id, title, description, created_at, updated_at) VALUES
(1, 1, 'Базовая компьютерная диагностика', 'Курс по работе с диагностическим оборудованием, кодами неисправностей и отчетами.', NOW(), NOW()),
(2, 2, 'Регламентное техническое обслуживание', 'Порядок проведения ТО, контрольные точки и оформление работ.', NOW(), NOW()),
(3, 4, 'Безопасность в ремзоне', 'Правила работы с подъемниками, инструментом, химией и электропитанием.', NOW(), NOW()),
(4, 5, 'Сервисная коммуникация', 'Единый стандарт общения с клиентом и фиксации согласований.', NOW(), NOW());

INSERT INTO course_materials (course_id, title, content, file_path, sort_order) VALUES
(1, 'Алгоритм первичной диагностики', 'Проверьте жалобу клиента, состояние АКБ, подключите сканер, считайте ошибки и сохраните отчет до сброса кодов.', '', 10),
(1, 'Работа с диагностическим сканером', 'Материал описывает подключение, выбор блока управления, чтение потоковых данных и базовые проверки исполнительных механизмов.', '', 20),
(2, 'Чек-лист технического обслуживания', 'Перед началом ТО сверяйте пробег, историю обслуживания, регламент производителя и наличие расходных материалов.', '', 10),
(3, 'Безопасная работа с подъемником', 'Автомобиль должен быть установлен по опорным точкам. Перед подъемом убедитесь в отсутствии людей и препятствий.', '', 10),
(4, 'Стандарт приема автомобиля', 'Фиксируйте жалобу клиента простым языком, согласуйте диагностику и обязательно фотографируйте видимые повреждения.', '', 10);

INSERT INTO user_courses (user_id, course_id, status, progress, started_at, completed_at) VALUES
(2, 1, 'active', 64, DATE_SUB(NOW(), INTERVAL 12 DAY), NULL),
(2, 2, 'active', 35, DATE_SUB(NOW(), INTERVAL 8 DAY), NULL),
(2, 3, 'completed', 100, DATE_SUB(NOW(), INTERVAL 30 DAY), DATE_SUB(NOW(), INTERVAL 20 DAY)),
(3, 4, 'active', 72, DATE_SUB(NOW(), INTERVAL 5 DAY), NULL),
(3, 3, 'completed', 100, DATE_SUB(NOW(), INTERVAL 26 DAY), DATE_SUB(NOW(), INTERVAL 18 DAY));

INSERT INTO tests (id, course_id, title, description, time_limit, passing_score) VALUES
(1, 1, 'Тест по базовой диагностике', 'Проверка знаний алгоритма диагностики и работы со сканером.', 20, 70),
(2, 3, 'Техника безопасности', 'Контроль знаний правил безопасной работы.', 15, 80);

INSERT INTO questions (id, test_id, question_text, question_type) VALUES
(1, 1, 'Что нужно сделать перед сбросом кодов ошибок?', 'single'),
(2, 1, 'Какие данные полезно сохранить в диагностическом отчете?', 'multiple'),
(3, 2, 'Когда можно поднимать автомобиль на подъемнике?', 'single');

INSERT INTO answers (question_id, answer_text, is_correct) VALUES
(1, 'Сохранить отчет с кодами и параметрами', 1),
(1, 'Сразу стереть ошибки', 0),
(1, 'Отключить аккумулятор без проверки', 0),
(2, 'Коды ошибок', 1),
(2, 'Потоковые данные', 1),
(2, 'Случайные фотографии из ремзоны', 0),
(3, 'После установки по опорным точкам и проверки зоны вокруг', 1),
(3, 'Когда автомобиль стоит рядом с подъемником', 0),
(3, 'Без проверки, если работа срочная', 0);

INSERT INTO test_results (user_id, test_id, score, total_questions, passed, started_at, completed_at) VALUES
(2, 2, 92, 1, 1, DATE_SUB(NOW(), INTERVAL 20 DAY), DATE_SUB(NOW(), INTERVAL 20 DAY)),
(3, 2, 88, 1, 1, DATE_SUB(NOW(), INTERVAL 18 DAY), DATE_SUB(NOW(), INTERVAL 18 DAY));

INSERT INTO notifications (user_id, title, message, is_read) VALUES
(2, 'Назначен курс', 'Вам назначен курс по базовой компьютерной диагностике.', 0),
(2, 'Новый материал', 'Добавлен чек-лист технического обслуживания.', 0),
(3, 'Тестирование', 'Доступен тест по технике безопасности.', 1);
