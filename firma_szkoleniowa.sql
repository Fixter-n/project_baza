-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2026 at 07:51 PM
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
-- Database: `firma_szkoleniowa`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `addUser` (IN `p_imie` VARCHAR(40), IN `p_nazwisko` VARCHAR(40), IN `p_email` VARCHAR(100))   BEGIN
	               INSERT INTO kursanci (imie, nazwisko, email) 
                   VALUES (p_imie, p_nazwisko, p_email);
                   END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `addUserRecord` (IN `p_kursant_id` INT, IN `p_szkolenie_id` INT)   BEGIN
INSERT INTO zapisy(kursant_id, szkolenie_id)
VALUES (p_kursant_id, p_szkolenie_id);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `deleteUser` (IN `p_id` INT)   BEGIN
DELETE FROM zapisy WHERE kursant_id = p_id;
DELETE FROM kursanci WHERE id = p_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `genUserList` ()   BEGIN
SELECT * FROM kursanci ORDER BY nazwisko;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `getRecordList` ()   BEGIN
SELECT zapisy.id, kursanci.numer, kursanci.imie, kursanci.nazwisko, szkolenia.nazwa
       FROM zapisy
       JOIN kursanci ON zapisy.kursant_id = kursanci.id
       JOIN szkolenia ON zapisy.szkolenie_id = szkolenia.id
       ORDER BY kursanci.numer;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `getTrainingList` ()   BEGIN
SELECT szkolenia.nazwa, szkolenia.cena, trenerzy.imie, trenerzy.nazwisko
       FROM szkolenia
       JOIN trenerzy ON szkolenia.trener_id = trenerzy.id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `updateUser` (IN `p_id` INT, IN `p_imie` VARCHAR(40), IN `p_nazwisko` VARCHAR(40), IN `p_email` VARCHAR(100))   BEGIN 
UPDATE kursanci SET imie = p_imie, nazwisko = p_nazwisko, email = p_email WHERE id = p_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `kursanci`
--

CREATE TABLE `kursanci` (
  `id` int(11) NOT NULL,
  `numer` int(11) DEFAULT NULL,
  `imie` varchar(50) DEFAULT NULL,
  `nazwisko` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kursanci`
--

INSERT INTO `kursanci` (`id`, `numer`, `imie`, `nazwisko`, `email`) VALUES
(254, 9, 'Mateusz', 'Wójcik', 'mateusz.wojcik@gmail.com'),
(256, 2, 'Julia', 'Kamińska', 'julia.kaminska@gmail.com'),
(258, 1, 'Jakub', 'Dąbrowski', 'jakub.dabrowski@gmail.com'),
(260, 8, 'Michał', 'Nowicki', 'michal.nowicki@gmail.com'),
(261, 7, 'Michał', 'Nowicki', 'm.nowicki2@gmail.com'),
(262, 3, 'Karol', 'Krawczyk', 'karol.krawczyk@gmail.com'),
(263, 10, 'Amelia', 'Zawadzka', 'amelia.zawadzka@gmail.com'),
(264, 5, 'Damian', 'Lis', 'damian.lis@gmail.com'),
(265, 4, 'Weronika', 'Król', 'weronika.krol@gmail.com'),
(269, 6, 'Maks', 'Marchenko', 'maks@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `szkolenia`
--

CREATE TABLE `szkolenia` (
  `id` int(11) NOT NULL,
  `nazwa` varchar(100) DEFAULT NULL,
  `cena` decimal(10,2) DEFAULT NULL,
  `trener_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `szkolenia`
--

INSERT INTO `szkolenia` (`id`, `nazwa`, `cena`, `trener_id`) VALUES
(1, 'Java podstawy', 1000.00, 1),
(2, 'SQL kurs', 800.00, 1),
(3, 'Excel zaawansowany', 900.00, 2),
(5, 'PHP i MySQL', 950.00, 2),
(6, 'Frontend Web Development', 1400.00, 3),
(7, 'Docker i Konteneryzacja', 1800.00, 4),
(8, 'Spring Boot i REST API', 2200.00, 5);

-- --------------------------------------------------------

--
-- Table structure for table `trenerzy`
--

CREATE TABLE `trenerzy` (
  `id` int(11) NOT NULL,
  `imie` varchar(50) DEFAULT NULL,
  `nazwisko` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trenerzy`
--

INSERT INTO `trenerzy` (`id`, `imie`, `nazwisko`) VALUES
(1, 'Adam', 'Nowak'),
(2, 'Ewa', 'Kowalczyk'),
(3, 'Jan', 'Kowalski'),
(4, 'Anna', 'Nowak'),
(5, 'Michał', 'Wiśniewski'),
(6, 'Karolina', 'Zielińska'),
(7, 'Tomasz', 'Kaczmarek');

-- --------------------------------------------------------

--
-- Table structure for table `zapisy`
--

CREATE TABLE `zapisy` (
  `id` int(11) NOT NULL,
  `kursant_id` int(11) DEFAULT NULL,
  `szkolenie_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `zapisy`
--

INSERT INTO `zapisy` (`id`, `kursant_id`, `szkolenie_id`) VALUES
(91, 256, 3),
(94, 264, 5),
(95, 263, 1),
(96, 258, 3),
(97, 261, 7),
(99, 260, 3),
(102, 258, 7),
(104, 269, 8);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kursanci`
--
ALTER TABLE `kursanci`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `szkolenia`
--
ALTER TABLE `szkolenia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trener_id` (`trener_id`);

--
-- Indexes for table `trenerzy`
--
ALTER TABLE `trenerzy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `zapisy`
--
ALTER TABLE `zapisy`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kursant_id` (`kursant_id`),
  ADD KEY `szkolenie_id` (`szkolenie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kursanci`
--
ALTER TABLE `kursanci`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=271;

--
-- AUTO_INCREMENT for table `szkolenia`
--
ALTER TABLE `szkolenia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `trenerzy`
--
ALTER TABLE `trenerzy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `zapisy`
--
ALTER TABLE `zapisy`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `szkolenia`
--
ALTER TABLE `szkolenia`
  ADD CONSTRAINT `szkolenia_ibfk_1` FOREIGN KEY (`trener_id`) REFERENCES `trenerzy` (`id`);

--
-- Constraints for table `zapisy`
--
ALTER TABLE `zapisy`
  ADD CONSTRAINT `zapisy_ibfk_1` FOREIGN KEY (`kursant_id`) REFERENCES `kursanci` (`id`),
  ADD CONSTRAINT `zapisy_ibfk_2` FOREIGN KEY (`szkolenie_id`) REFERENCES `szkolenia` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
