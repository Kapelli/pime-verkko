-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Isäntä: 127.0.0.1:3306
-- Luontiaika: 12.12.2026 klo 15:46
-- Palvelimen versio: 8.4.7
-- PHP-versio 8.5.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Tietokanta: `pimeaverkko`
--

-- --------------------------------------------------------

--
-- Rakenne taululle `groups`
--

DROP TABLE IF EXISTS `groups`;
CREATE TABLE IF NOT EXISTS `groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_User_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Herättimet `groups`
--
DROP TRIGGER IF EXISTS `decrement_user_group_count`;
DELIMITER $$
CREATE TRIGGER `decrement_user_group_count` AFTER DELETE ON `groups` FOR EACH ROW BEGIN
  UPDATE `user`
  SET groups_created = GREATEST(groups_created - 1, 0)
  WHERE id = OLD.user_id;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `increment_user_group_count`;
DELIMITER $$
CREATE TRIGGER `increment_user_group_count` AFTER INSERT ON `groups` FOR EACH ROW BEGIN
  UPDATE `user`
  SET groups_created = groups_created + 1
  WHERE id = NEW.user_id;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `limit_user_groups`;
DELIMITER $$
CREATE TRIGGER `limit_user_groups` BEFORE INSERT ON `groups` FOR EACH ROW BEGIN
  DECLARE group_count INT;
  DECLARE group_limit INT;

  SELECT max_groups INTO group_limit
  FROM `user`
  WHERE id = NEW.user_id;

  SELECT COUNT(*) INTO group_count
  FROM `groups`
  WHERE user_id = NEW.user_id;

  IF group_count >= group_limit THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Kayttajan ryhmien enimmäismaara on saavutettu';
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Rakenne taululle `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `group_id` int NOT NULL,
  `user_id` int NOT NULL,
  `author` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `POST_FK_user_id` (`user_id`),
  KEY `POST_FK_group_id` (`group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Rakenne taululle `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `groups_created` int NOT NULL DEFAULT '0',
  `max_groups` int NOT NULL DEFAULT '2',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Näkymän vararakenne `user_group_stats`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `user_group_stats`;
CREATE TABLE IF NOT EXISTS `user_group_stats` (
`user_id` int
,`name` varchar(128)
,`email` varchar(128)
,`groups_created` int
,`max_groups` int
,`groups_in_groups_table` bigint
);

-- --------------------------------------------------------

--
-- Näkymän rakenne `user_group_stats`
--
DROP TABLE IF EXISTS `user_group_stats`;

DROP VIEW IF EXISTS `user_group_stats`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `user_group_stats`  AS SELECT `u`.`id` AS `user_id`, `u`.`name` AS `name`, `u`.`email` AS `email`, `u`.`groups_created` AS `groups_created`, `u`.`max_groups` AS `max_groups`, count(`g`.`id`) AS `groups_in_groups_table` FROM (`user` `u` left join `groups` `g` on((`g`.`user_id` = `u`.`id`))) GROUP BY `u`.`id`, `u`.`name`, `u`.`email`, `u`.`groups_created`, `u`.`max_groups` ;

--
-- Rajoitteet vedostauluille
--

--
-- Rajoitteet taululle `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `FK_User_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;

--
-- Rajoitteet taululle `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `POST_FK_group_id` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `POST_FK_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
