-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 09:36 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `butterflix`
--
DROP DATABASE IF EXISTS `butterflix`;
CREATE DATABASE IF NOT EXISTS `butterflix` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `butterflix`;

-- --------------------------------------------------------

--
-- Table structure for table `actors`
--

CREATE TABLE `actors` (
  `actor_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `bio` text DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `commentable_id` int(11) NOT NULL,
  `commentable_type` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `episodes`
--

CREATE TABLE `episodes` (
  `episode_id` int(11) NOT NULL,
  `series_id` int(11) NOT NULL,
  `episode_number` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `video_url` varchar(255) NOT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `episodes`
--

INSERT INTO `episodes` (`episode_id`, `series_id`, `episode_number`, `title`, `description`, `duration`, `video_url`, `views`, `created_at`) VALUES
(1, 1, 1, 'SPY×FAMILY - Tập 01 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/rSKunCzOows?si=HPKQHt0GHP0FYtwP', 0, '2025-11-14 07:45:34'),
(2, 1, 2, 'SPY×FAMILY - Tập 02 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/tw34XM-LGzo?si=EiAAMYLh99OVeTcc', 0, '2025-11-14 07:46:13'),
(3, 1, 3, 'SPY×FAMILY - Tập 03 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/BeSyI9PpQvc?si=HWH9ARmRd_2s4nZ3', 0, '2025-11-14 07:46:57'),
(4, 1, 4, 'SPY×FAMILY - Tập 04 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/4ruyZJHvV3E?si=HTeURpy8lHoCuEPN', 0, '2025-11-14 07:47:24'),
(5, 1, 5, 'SPY×FAMILY - Tập 05 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/lBiKKMF25OU?si=CLH7t6xNtraSTyaO', 0, '2025-11-14 07:48:02'),
(6, 1, 6, 'SPY×FAMILY - Tập 06 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/LDcF3pv8Hts?si=5W4YfDFiJJO3L1xT', 0, '2025-11-14 07:48:33'),
(7, 1, 7, 'SPY×FAMILY - Tập 07 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/3vY8TaDrYrA?si=aj2riABqdpRqjKDy', 0, '2025-11-14 07:49:00'),
(8, 1, 8, 'SPY×FAMILY - Tập 08 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/7RkPV7w5OzY?si=8RSqQSpm6FQkmfJx', 0, '2025-11-14 07:49:26'),
(10, 1, 9, 'SPY×FAMILY - Tập 09 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/DqQbOmqz7fQ?si=AMLtsnEGc9rjbXs9', 0, '2025-11-14 07:50:27'),
(11, 1, 10, 'SPY×FAMILY - Tập 10 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/Gsq0HsYzC-E?si=r4rYf5p6XLBx2Euo', 0, '2025-11-14 07:50:59'),
(12, 1, 11, 'SPY×FAMILY - Tập 11 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/wGgoxpx-sxk?si=AkRn4jojl25TGZrj', 0, '2025-11-14 07:51:33'),
(13, 1, 12, 'SPY×FAMILY - Tập 12 [Việt dub]', NULL, NULL, 'https://www.youtube.com/embed/2z1WgUH4OLs?si=L8mnx59TS1a2ty0f', 0, '2025-11-14 07:52:10');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `genre_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`genre_id`, `name`, `description`) VALUES
(1, 'Phiêu lưu (Adventure)', 'Thể loại này tập trung vào một hành trình hoặc một nhiệm vụ. Nhân vật chính (thường là một nhóm) rời khỏi môi trường quen thuộc để khám phá những vùng đất mới, đối mặt với thử thách, vượt qua nguy hiểm để đạt được một mục tiêu cụ thể (như tìm kho báu, cứu ai đó, hoặc giải cứu thế giới).'),
(2, 'Hài hước (Comedy)', 'Mục tiêu chính là gây cười cho khán giả. Phim sử dụng các tình huống trớ trêu, lời thoại dí dỏm, sự ngốc nghếch đáng yêu của nhân vật, hoặc các hành động cường điệu (slapstick) để tạo tiếng cười. Thường thì thể loại này sẽ lồng ghép một bài học ý nghĩa.'),
(3, 'Cổ tích / Giả tưởng (Fairy Tale / Fantasy)', 'Đây là thể loại kinh điển, thường bao gồm các yếu tố phép thuật, sinh vật thần thoại (rồng, tiên...), các vương quốc, hoàng tử, công chúa. Cốt truyện thường xoay quanh cuộc chiến kinh điển giữa cái thiện và cái ác.'),
(4, 'Khoa học viễn tưởng (Sci-Fi)', 'Lấy bối cảnh ở tương lai, ngoài không gian, hoặc một thế giới song song. Phim tập trung vào công nghệ tiên tiến, robot, người ngoài hành tinh, du hành thời gian, hoặc khám phá các khái niệm khoa học (thường được hư cấu).'),
(5, 'Gia đình / Đời thường (Family / Slice of Life)', 'Dù hầu hết phim hoạt hình đều hướng đến gia đình, thể loại này đặc biệt đặt trọng tâm vào mối quan hệ và xung đột giữa các thành viên. Phim khai thác các chủ đề như trưởng thành, tình bạn, mâu thuẫn thế hệ, và tầm quan trọng của sự thấu hiểu, gắn kết.'),
(6, 'Hành động (Action)', 'Tập trung vào các cảnh chiến đấu, rượt đuổi, và những thử thách thể chất ngoạn mục. Nhịp phim thường nhanh, kịch tính, và kỹ xảo hình ảnh (animation) được đẩy lên cao trào. Thường kết hợp chặt chẽ với thể loại phiêu lưu hoặc siêu anh hùng'),
(7, 'Nhạc kịch (Musical)', 'Đây là một thể loại rất đặc biệt, nơi âm nhạc, bài hát và vũ đạo không chỉ dùng để làm nền mà còn là phương tiện chính để kể chuyện. Các nhân vật sẽ bộc lộ cảm xúc, suy nghĩ nội tâm, hoặc thúc đẩy cốt truyện tiến lên bằng cách... đột nhiên cất tiếng hát. Những bài hát này thường được dàn dựng rất công phu và là một phần không thể thiếu của bộ phim.'),
(8, 'Lãng mạn (romantic)', 'Lãng mạn (romantic) là một thể loại nghệ thuật và văn học tập trung vào các mối quan hệ tình cảm, cảm xúc đam mê và hành trình tình yêu của các nhân vật.');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `release_year` year(4) DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `director` varchar(100) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `average_rating` decimal(3,1) DEFAULT 0.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `description`, `duration`, `release_year`, `poster_url`, `trailer_url`, `country`, `director`, `views`, `is_featured`, `created_at`, `updated_at`, `average_rating`) VALUES
(2, 'Vua Sư Tử (The Lion King)', 'Bộ phim theo chân Simba, một chú sư tử con được sinh ra để kế vị ngai vàng. Khi bi kịch ập đến do âm mưu của người chú Scar, Simba phải trốn chạy và bắt đầu hành trình phiêu lưu để trưởng thành, tìm lại chính mình và quay về đòi lại vị trí hợp pháp của mình, tất cả được kể qua những bài hát kinh điển.', 88, '1994', 'assets/images/lionking.jpg', 'https://youtu.be/wyDSWHfYLf8?si=iq4PeL2SfF45AN_2', 'Hoa Kỳ (Mỹ)', NULL, 0, 0, '2025-11-14 05:56:45', '2025-11-19 08:18:44', 2.9),
(3, 'WALL-E (Robot Biết Yêu)', 'Lấy bối cảnh Trái Đất trong tương lai bị bỏ hoang, WALL-E là robot dọn rác cuối cùng còn hoạt động. Cuộc sống đơn độc của cậu thay đổi khi gặp robot EVE. Vì tình yêu, WALL-E bắt đầu một cuộc phiêu lưu vĩ đại ngoài không gian, vô tình nắm giữ chìa khóa cho tương lai của nhân loại.', 97, '2008', 'assets/images/walle.jpg', 'https://youtu.be/pATSLKKeKVY?si=HNEfViJhXQNvR6Iq', 'Hoa Kỳ (Mỹ)', NULL, 0, 0, '2025-11-14 06:07:31', '2025-11-19 08:18:44', 4.1),
(4, 'Vùng Đất Linh Hồn (Spirited Away)', 'Cô bé Chihiro và gia đình vô tình lạc vào một thế giới kỳ lạ của các linh hồn. Sau khi bố mẹ bị biến thành heo, Chihiro phải làm việc tại một nhà tắm hơi bí ẩn để sinh tồn và tìm cách giải cứu họ. Đây là một chuyến phiêu lưu kỳ ảo, giàu trí tưởng tượng về lòng dũng cảm và sự trưởng thành.', 125, '2001', 'assets/images/vungdatlinhhon.jpg', 'https://youtu.be/eTfOjIoLhXo?si=H5YVX9G-ndQPTuT-', 'Japan', NULL, 0, 0, '2025-11-14 06:16:03', '2025-11-19 08:14:16', 5.0),
(5, 'Không Đau Nữa Rồi', 'EXSH , Đội trưởng 52hz, Mỹ Mỹ, Mộng Cam, Châu Bùi, Pháp Kiều', 8, '2025', 'assets/images/kdnr.jpg', 'https://youtu.be/JutF0zoPzto?si=pl5UD7XR2FiexXbt', 'Việt Nam', NULL, 0, 0, '2025-11-14 06:24:59', '2025-11-19 08:18:44', 4.3);

-- --------------------------------------------------------

--
-- Table structure for table `movie_actors`
--

CREATE TABLE `movie_actors` (
  `movie_id` int(11) NOT NULL,
  `actor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `movie_genres`
--

CREATE TABLE `movie_genres` (
  `movie_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movie_genres`
--

INSERT INTO `movie_genres` (`movie_id`, `genre_id`) VALUES
(2, 1),
(2, 5),
(2, 7),
(3, 1),
(3, 2),
(3, 4),
(3, 8),
(4, 1),
(4, 3),
(4, 5),
(5, 7);

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `rateable_id` int(11) NOT NULL,
  `rateable_type` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `user_id`, `rating`, `rateable_id`, `rateable_type`, `created_at`) VALUES
(1, 9, 5, 4, 'movie', '2025-11-19 08:14:12');

-- --------------------------------------------------------

--
-- Table structure for table `series`
--

CREATE TABLE `series` (
  `series_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `total_episodes` int(11) DEFAULT NULL,
  `release_year` year(4) DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `director` varchar(100) DEFAULT NULL,
  `status` enum('ongoing','completed') DEFAULT 'ongoing',
  `views` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `average_rating` decimal(3,1) DEFAULT 0.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `series`
--

INSERT INTO `series` (`series_id`, `title`, `description`, `total_episodes`, `release_year`, `poster_url`, `trailer_url`, `country`, `director`, `status`, `views`, `is_featured`, `created_at`, `updated_at`, `average_rating`) VALUES
(1, 'Spy x Family (Gia Đình Điệp Viên)', 'Để thực hiện nhiệm vụ bí mật, điệp viên hàng đầu \"Twilight\" phải tạo ra một gia đình giả. Anh không hề biết rằng, người vợ anh nhận nuôi lại là một sát thủ, và cô con gái \"bình thường\" lại là một nhà ngoại cảm có thể đọc được suy nghĩ của mọi người. Bộ phim cân bằng hoàn hảo giữa những pha hành động mãn nhãn và các tình huống \"dở khóc dở cười\" khi họ cố gắng che giấu bí mật của mình và trở thành một gia đình thực thụ.', NULL, '2022', 'assets/images/giadinhdiepvien.jpg', 'https://youtu.be/rzRUlBcmsDo?si=W7jSmGwKDDW_QlaJ', 'Japan', NULL, 'ongoing', 0, 0, '2025-11-14 06:56:55', '2025-11-19 08:18:44', 3.5),
(2, 'Frieren: Pháp Sư Tiễn Táng (Frieren: Beyond Journey\'s End)', 'Bộ phim bắt đầu khi cuộc phiêu lưu... đã kết thúc. Frieren, một yêu tinh (elf) sống gần như bất tử, chứng kiến những người đồng đội anh hùng của mình lần lượt già đi và qua đời. Cảm thấy hối tiếc vì đã không tìm hiểu họ kỹ hơn, cô bắt đầu một cuộc hành trình mới để hiểu về con người và ý nghĩa của thời gian. Đây là một chuyến phiêu lưu nhẹ nhàng, sâu lắng và rất cảm động.', NULL, '2023', 'assets/images/frieren.jpg', 'https://youtu.be/y2q2I1PG8Zs?si=NUSU27FfohLWde-y', 'Japan', NULL, 'ongoing', 0, 0, '2025-11-14 07:01:23', '2025-11-19 08:18:44', 4.6),
(3, 'Thanh Gươm Diệt Quỷ (Demon Slayer: Kimetsu no Yaiba)', 'Phim theo chân Tanjiro Kamado, một cậu bé tốt bụng có cả gia đình bị quỷ sát hại, ngoại trừ người em gái Nezuko bị biến thành quỷ. Quyết tâm trả thù và tìm cách biến em gái trở lại thành người, Tanjiro gia nhập Sát Quỷ Đội. Bộ phim nổi tiếng toàn cầu nhờ chất lượng hình ảnh (animation) đỉnh cao, các trận chiến \"đã mắt\" và một cốt truyện giàu cảm xúc.', NULL, '2022', 'assets/images/kny.jpg', 'https://youtu.be/ljKyDDJOB64?si=pKUX2nGd1uRIBqXS', 'Japan', NULL, 'ongoing', 0, 0, '2025-11-14 07:12:07', '2025-11-19 08:18:44', 4.8),
(4, 'Lúc Đó Tôi Đã Chuyển Sinh Thành Slime (That Time I Got Reincarnated as a Slime)', 'Một nhân viên văn phòng 37 tuổi người Nhật bị sát hại và tái sinh ở một thế giới phép thuật... dưới hình dạng một con Slime (chất nhờn). Với cái tên mới là Rimuru, cậu sử dụng trí thông minh và khả năng \"Kẻ Săn Mồi\" (cho phép hấp thụ kỹ năng của bất cứ thứ gì) để kết bạn, xây dựng một vương quốc quái vật đa chủng tộc, và dần trở thành một thế lực lớn trong thế giới mới.', NULL, '2022', 'assets/images/slime.jpg', 'https://youtu.be/sa0tBv_IVxU?si=JTWIhhkjPqt0FOeb', 'Japan', NULL, 'ongoing', 0, 0, '2025-11-14 07:16:13', '2025-11-19 08:18:44', 2.9);

-- --------------------------------------------------------

--
-- Table structure for table `series_actors`
--

CREATE TABLE `series_actors` (
  `series_id` int(11) NOT NULL,
  `actor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `series_genres`
--

CREATE TABLE `series_genres` (
  `series_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `series_genres`
--

INSERT INTO `series_genres` (`series_id`, `genre_id`) VALUES
(1, 2),
(1, 5),
(1, 6),
(1, 8),
(2, 1),
(2, 3),
(2, 5),
(3, 1),
(3, 3),
(3, 6),
(4, 1),
(4, 2),
(4, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `full_name`, `avatar_url`, `role`, `created_at`, `updated_at`) VALUES
(6, 'admin', 'admin@butterflix.com', '$2y$10$BZ2iW5PczVEIJ8fBkGwDk.qrhmSNArONp.73HwJZJya8JbVidD/QC', 'Quản Trị Viên', NULL, 'admin', '2025-11-14 02:11:39', '2025-11-14 05:35:04'),
(7, 'khach', 'khach@gmail.com', '$2y$10$Itn9DS8zykCoHzeIkcwCEuX0zxErEnRLQfLoqa.bce2pkVJvKvNT.', ' Khách hàng', NULL, 'user', '2025-11-14 02:12:22', '2025-11-14 05:35:39'),
(8, 'Han', 'han@gmail.com', '$2y$10$sPFj4hfbniPPQU4q5fjYn.3vpTbAzMrYjlR5jTK6KCdQqLT2pjHIG', NULL, NULL, 'user', '2025-11-14 09:08:26', '2025-11-14 09:08:26'),
(9, 'Dora', 'dora@gmail.com', '$2y$10$zr5o466GGhL.dd64l6P58ON9iFqyCa6D9je2NPtEtsEe54HJ9h.aK', NULL, NULL, 'user', '2025-11-19 08:13:00', '2025-11-19 08:13:00');

-- --------------------------------------------------------

--
-- Table structure for table `watch_history`
--

CREATE TABLE `watch_history` (
  `history_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `watched_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `progress` int(11) DEFAULT 0,
  `watchable_id` int(11) NOT NULL,
  `watchable_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`actor_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `comments_commentable_index` (`commentable_id`,`commentable_type`);

--
-- Indexes for table `episodes`
--
ALTER TABLE `episodes`
  ADD PRIMARY KEY (`episode_id`),
  ADD UNIQUE KEY `unique_episode` (`series_id`,`episode_number`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`genre_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`);

--
-- Indexes for table `movie_actors`
--
ALTER TABLE `movie_actors`
  ADD PRIMARY KEY (`movie_id`,`actor_id`),
  ADD KEY `actor_id` (`actor_id`);

--
-- Indexes for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD PRIMARY KEY (`movie_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD UNIQUE KEY `unique_user_rateable` (`user_id`,`rateable_id`,`rateable_type`),
  ADD KEY `ratings_rateable_index` (`rateable_id`,`rateable_type`);

--
-- Indexes for table `series`
--
ALTER TABLE `series`
  ADD PRIMARY KEY (`series_id`);

--
-- Indexes for table `series_actors`
--
ALTER TABLE `series_actors`
  ADD PRIMARY KEY (`series_id`,`actor_id`),
  ADD KEY `actor_id` (`actor_id`);

--
-- Indexes for table `series_genres`
--
ALTER TABLE `series_genres`
  ADD PRIMARY KEY (`series_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `watch_history`
--
ALTER TABLE `watch_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `watch_history_watchable_index` (`watchable_id`,`watchable_type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actors`
--
ALTER TABLE `actors`
  MODIFY `actor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `episodes`
--
ALTER TABLE `episodes`
  MODIFY `episode_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `genre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `series`
--
ALTER TABLE `series`
  MODIFY `series_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `watch_history`
--
ALTER TABLE `watch_history`
  MODIFY `history_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `episodes`
--
ALTER TABLE `episodes`
  ADD CONSTRAINT `episodes_ibfk_1` FOREIGN KEY (`series_id`) REFERENCES `series` (`series_id`) ON DELETE CASCADE;

--
-- Constraints for table `movie_actors`
--
ALTER TABLE `movie_actors`
  ADD CONSTRAINT `movie_actors_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_actors_ibfk_2` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`actor_id`) ON DELETE CASCADE;

--
-- Constraints for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `movie_genres_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `series_actors`
--
ALTER TABLE `series_actors`
  ADD CONSTRAINT `series_actors_ibfk_1` FOREIGN KEY (`series_id`) REFERENCES `series` (`series_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `series_actors_ibfk_2` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`actor_id`) ON DELETE CASCADE;

--
-- Constraints for table `series_genres`
--
ALTER TABLE `series_genres`
  ADD CONSTRAINT `series_genres_ibfk_1` FOREIGN KEY (`series_id`) REFERENCES `series` (`series_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `series_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`) ON DELETE CASCADE;

--
-- Constraints for table `watch_history`
--
ALTER TABLE `watch_history`
  ADD CONSTRAINT `watch_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
