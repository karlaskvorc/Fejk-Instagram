SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Zbirka podatkov: `vaja1`
--

DROP DATABASE IF EXISTS vaja1;
CREATE DATABASE IF NOT EXISTS `vaja1` DEFAULT CHARACTER SET utf8 COLLATE utf8_slovenian_ci;
USE `vaja1`;

-- --------------------------------------------------------

--
-- Struktura tabele `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts`
(
    `id` int (11) NOT NULL AUTO_INCREMENT,
    `user_id` int (11) NOT NULL,
    `descr` text COLLATE utf8_slovenian_ci NOT NULL,
    `date_posted` text COLLATE utf8_slovenian_ci NOT NULL,
    `number_likes` int COLLATE utf8_slovenian_ci NOT NULL,
    `image` longblob NOT NULL,
    `is_hidden` boolean,
    `user_name` text COLLATE utf8_slovenian_ci NOT NULL,

    PRIMARY KEY(`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE =utf8_slovenian_ci;
COMMIT;

-- --------------------------------------------------------

--
-- Struktura tabele `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users`
(
    `id` int (11) NOT NULL AUTO_INCREMENT,
    `number_posts` int COLLATE utf8_slovenian_ci NOT NULL,
    `nickname` text COLLATE utf8_slovenian_ci NOT NULL,
    `name` text COLLATE utf8_slovenian_ci NOT NULL,
    `surname` text COLLATE utf8_slovenian_ci NOT NULL,
    `password` text COLLATE utf8_slovenian_ci NOT NULL,
    `email` text COLLATE utf8_slovenian_ci NOT NULL,
    `age` text COLLATE utf8_slovenian_ci NOT NULL,
    `sex` boolean NOT NULL,
    `mobile_num` text COLLATE utf8_slovenian_ci DEFAULT NULL,
    `image` longblob NOT NULL,
    PRIMARY KEY(`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE =utf8_slovenian_ci;
COMMIT;

INSERT INTO `users` (`id`, `number_posts`, `nickname`,`name`, `surname`,`password`,`email`,`age`,`sex`,`mobile_num`,`image`) VALUES
(1, 0,'admin1','admin1','admin1','6c7ca345f63f835cb353ff15bd6c5e052ec08e7a','admin1@gmail.com','18',true,'+385989806634','0'),
(2, 0,'admin2','admin2','admin2','315f166c5aca63a157f7d41007675cb44a948b33','admin2@hotmail.com','22',false,'+38669668538','0');

-- --------------------------------------------------------

--
-- Struktura tabele `followers`
--

DROP TABLE IF EXISTS `followers`;
CREATE TABLE IF NOT EXISTS `followers`
(
    `id` int (11) NOT NULL AUTO_INCREMENT,
    `user_id_1` int (11) NOT NULL,
    `user_id_2` int (11) NOT NULL,
    PRIMARY KEY(`id`)
    ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE =utf8_slovenian_ci;
COMMIT;

-- --------------------------------------------------------

-- --------------------------------------------------------

--
-- Struktura tabele `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments`
(
    `id` int (11) NOT NULL AUTO_INCREMENT,
    `post_id` int (11) NOT NULL,
    `user_name` text COLLATE utf8_slovenian_ci NOT NULL,
    `descr` text COLLATE utf8_slovenian_ci NOT NULL,
    `date_posted` text COLLATE utf8_slovenian_ci NOT NULL,
    `number_likes` int COLLATE utf8_slovenian_ci NOT NULL,
    `user_id` int COLLATE utf8_slovenian_ci NOT NULL,
    PRIMARY KEY(`id`)
    ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE =utf8_slovenian_ci;
COMMIT;

-- --------------------------------------------------------

-- --------------------------------------------------------

--
-- Struktura tabele `tags`
--

DROP TABLE IF EXISTS `tags`;
CREATE TABLE IF NOT EXISTS `tags`
(
    `id` int (11) NOT NULL AUTO_INCREMENT,
    `post_id` int (11) NOT NULL,
    `name` text COLLATE utf8_slovenian_ci NOT NULL,
    PRIMARY KEY(`id`)
    ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8 COLLATE =utf8_slovenian_ci;
COMMIT;

-- --------------------------------------------------------


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
