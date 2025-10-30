-- Дамп базы данных pets_shelter
-- Версия: 1.0
-- Дата создания: 2024

SET FOREIGN_KEY_CHECKS=0;
DROP DATABASE IF EXISTS `pets_shelter`;
CREATE DATABASE `pets_shelter` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pets_shelter`;

--
-- Структура таблицы `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `age` float NOT NULL,
  `description` text,
  `image_url` varchar(500) DEFAULT NULL,
  `added_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `idx_type_active` (`type`,`is_active`),
  KEY `idx_search` (`name`,`description`(255))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `pets`
--

INSERT INTO `pets` (`id`, `name`, `type`, `age`, `description`, `image_url`, `added_date`, `is_active`) VALUES
(1, 'Моня', 'cat', 3, 'Спокойный кот, не любит на руки.', 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?w=400&q=80', '2024-01-15 10:00:00', 1),
(2, 'Бублик', 'dog', 1, 'Игривая и активная, любит гулять.', 'https://images.unsplash.com/photo-1581285217236-a2355291f9c9?w=400&q=80', '2024-01-14 09:30:00', 1),
(3, 'Тучка', 'cat', 2, 'Ласковая, любит окна и поваляться.', 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&q=80', '2024-01-13 14:20:00', 1),
(4, 'Рекс', 'dog', 6, 'Спокойный сторожевой пёс.', 'https://images.unsplash.com/photo-1507146426996-ef05306b995a?w=400&q=80', '2024-01-12 11:45:00', 1),
(5, 'Перо', 'bird', 0.5, 'Птица — любит семечки.', 'https://images.unsplash.com/photo-1702452957177-94a26699f7e1?w=400&q=80', '2024-01-11 16:30:00', 1),
(6, 'Луна', 'cat', 4, 'Не любит громкую музыку.', 'https://images.unsplash.com/photo-1472491235688-bdc81a63246e?w=400&q=80', '2024-01-10 13:15:00', 1),
(7, 'Гром', 'dog', 0.8, 'Щенок — любит обниматься.', 'https://images.unsplash.com/photo-1518020382113-a7e8fc38eac9?w=400&q=80', '2024-01-09 08:45:00', 1),
(8, 'Пихта', 'bird', 3, 'Птица, любит сидеть на плече.', 'https://images.unsplash.com/photo-1486365227551-f3f90034a57c?w=400&q=80', '2024-01-08 17:20:00', 1),
(9, 'Багира', 'cat', 2, 'Черная кошка, очень грациозная.', 'https://images.unsplash.com/photo-1533738363-b7f9aef128ce?w=400&q=80', '2024-01-07 10:30:00', 1),
(10, 'Шарик', 'dog', 4, 'Дружелюбный пёс, любит детей.', 'https://images.unsplash.com/photo-1521673461164-de300ebcfb17?w=400&q=80', '2024-01-06 14:50:00', 1);

--
-- Структура таблицы `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pet_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `message` text,
  `submission_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) DEFAULT 'new',
  PRIMARY KEY (`id`),
  KEY `pet_id` (`pet_id`),
  KEY `idx_status_date` (`status`,`submission_date`),
  CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `submissions`
--

INSERT INTO `submissions` (`id`, `pet_id`, `customer_name`, `phone`, `message`, `submission_date`, `status`) VALUES
(1, 1, 'Анна Петрова', '+77001234567', 'Хочу взять кота для квартиры', '2024-01-16 09:15:00', 'new'),
(2, 2, 'Иван Сидоров', '+77007654321', 'Ищу активную собаку для дома', '2024-01-16 10:30:00', 'processing'),
(3, NULL, 'Мария Козлова', '+77005554433', 'Хочу помочь приюту, могу взять любого питомца', '2024-01-16 11:45:00', 'new');

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2024-01-01 00:00:00');

SET FOREIGN_KEY_CHECKS=1;
