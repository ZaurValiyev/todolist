SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET NAMES utf8mb4;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#6c757d'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

INSERT INTO `categories` (`id`, `name`, `color`) VALUES
(1, 'Studies', '#0d6efd'),
(2, 'Work', '#6f42c1'),
(3, 'Shopping', '#fd7e14'),
(4, 'Home', '#198754');

CREATE TABLE `priorities` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

INSERT INTO `priorities` (`id`, `name`, `level`) VALUES
(1, 'Low', 1),
(2, 'Medium', 2),
(3, 'High', 3);

CREATE TABLE `statuses` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

INSERT INTO `statuses` (`id`, `name`) VALUES
(4, 'Cancelled'),
(3, 'Completed'),
(2, 'In Progress'),
(1, 'Pending');

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `name` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

INSERT INTO `tags` (`id`, `name`) VALUES
(5, 'errand'),
(2, 'exam'),
(4, 'online'),
(3, 'project'),
(1, 'urgent');

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `priority_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  `due_date` date DEFAULT NULL,
  `completion_pct` int(11) NOT NULL DEFAULT 0,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

INSERT INTO `tasks` (`id`, `title`, `description`, `category_id`, `priority_id`, `status_id`, `due_date`, `completion_pct`, `is_archived`, `created_at`, `updated_at`, `completed_at`) VALUES
(1, 'Finish networking exercises', 'Subnetting and VLSM worksheet', 1, 3, 2, '2026-12-09', 60, 0, '2026-12-07 05:07:19', NULL, NULL),
(2, 'Prepare for software engineering exam', 'Review lectures 01-06', 1, 3, 1, '2026-12-17', 0, 0, '2026-12-07 05:07:19', NULL, NULL),
(3, 'Submit CV', 'Send CV by email', 2, 3, 3, '2026-12-03', 100, 0, '2026-12-07 05:07:19', NULL, '2026-12-03 00:00:00'),
(4, 'Buy groceries', 'Milk, bread, eggs', 3, 1, 1, '2026-12-08', 0, 0, '2026-12-07 05:07:19', NULL, NULL),
(5, 'Clean the room', NULL, 4, 1, 1, '2026-12-05', 0, 0, '2026-12-07 05:07:19', NULL, NULL),
(6, 'Build task manager project', 'PHP + MySQL back-end', 1, 2, 2, '2026-12-21', 30, 0, '2026-12-07 05:07:19', NULL, NULL),
(8, 'Team meeting notes', 'Write summary', 2, 2, 1, NULL, 0, 0, '2026-12-07 05:07:19', NULL, NULL),
(9, 'Play new games', 'After the exams are over', 4, 1, 2, '2026-12-07', 0, 0, '2026-12-07 07:35:37', NULL, NULL),
(11, 'Prepare the peer evaluation demo', 'Check every page on Alwaysdata', 1, 3, 1, '2026-12-31', 0, 0, '2026-12-22 15:01:00', NULL, NULL),
(12, 'Pay phone bill', NULL, 4, 2, 3, '2026-12-15', 100, 0, '2026-12-10 09:12:00', '2026-12-14 18:40:00', '2026-12-14 18:40:00'),
(13, 'Read the PDO chapter', 'bindParam, bindValue and fetch modes', 1, 2, 3, '2026-12-12', 100, 0, '2026-12-08 10:00:00', '2026-12-11 21:15:00', '2026-12-11 21:15:00'),
(14, 'Buy a new notebook', NULL, 3, 1, 3, '2026-12-10', 100, 0, '2026-12-07 16:30:00', '2026-12-09 13:05:00', '2026-12-09 13:05:00'),
(15, 'Write the project report', 'Technical choices, security, architecture', 1, 3, 2, '2026-12-26', 50, 0, '2026-12-20 11:00:00', '2026-12-21 17:30:00', NULL),
(16, 'Register for winter exams', 'Online registration on the university portal', 1, 3, 3, '2026-11-28', 100, 0, '2026-11-20 09:30:00', '2026-11-26 14:00:00', '2026-11-26 14:00:00');

CREATE TABLE `task_tags` (
  `task_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

INSERT INTO `task_tags` (`task_id`, `tag_id`) VALUES
(1, 1),
(1, 3),
(2, 1),
(2, 2),
(3, 1),
(4, 5),
(6, 3),
(6, 4),
(11, 1),
(11, 3),
(12, 5),
(13, 2),
(13, 4),
(14, 5),
(15, 3),
(16, 1),
(16, 2),
(16, 4);

ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

ALTER TABLE `priorities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `priority_id` (`priority_id`),
  ADD KEY `status_id` (`status_id`);

ALTER TABLE `task_tags`
  ADD PRIMARY KEY (`task_id`,`tag_id`),
  ADD KEY `tag_id` (`tag_id`);

ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `priorities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `statuses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`priority_id`) REFERENCES `priorities` (`id`),
  ADD CONSTRAINT `tasks_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`);

ALTER TABLE `task_tags`
  ADD CONSTRAINT `task_tags_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;
COMMIT;