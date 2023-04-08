SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
-- ----------------------------
-- Table structure for CD
-- ----------------------------
CREATE TABLE `CD` (
    `CD_NUMBER` int(11) NOT NULL,
    `TITLE` varchar(255) NOT NULL,
    `PRODUCER` varchar(255) NOT NULL,
    `YEAR` int(11) NOT NULL,
    `COPIES` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for CLIENT
-- ----------------------------
CREATE TABLE `CLIENT` (
    `CLIENT_NUMBER` int(11) NOT NULL,
    `FIRST_NAME` varchar(255) NOT NULL,
    `LAST_NAME` varchar(255) NOT NULL,
    `EMAIL_ADDRESS` varchar(255) NOT NULL,
    `PHONE_NUMBER` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for EMPLOYEE
-- ----------------------------
CREATE TABLE `EMPLOYEE` (
    `EMP_ID` int(11) NOT NULL,
    `FIRST_NAME` varchar(255) NOT NULL,
    `LAST_NAME` varchar(255) NOT NULL,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `EMPLOYEE` (
    `EMP_ID`,
    `FIRST_NAME`,
    `LAST_NAME`
  )
VALUES (
    '1',
    'Karen',
    'McScream'
  ),
  (
    '2',
    'Ken',
    'Bland'
  ),
  (
    '3',
    'David',
    'Tutera'
  ),
  (
    '4',
    'Mindy',
    'Weiss'
  ),
  (
    '5',
    'Preston',
    'Baily'
  ),
  (
    '6',
    'Colin',
    'Cowie'
  ),
  (
    '7',
    'Paris',
    'Hilton'
  )
  (
    '8',
    'Brian',
    'Firkus'
  ),
  (
    '9',
    'Sonny John',
    'Moore'
  ),
  (
    '10',
    'Tijs Michiel',
    'Verwest'
  );

-- ----------------------------
-- Table structure for EVENT
-- ----------------------------
CREATE TABLE `EVENT` (
    `EVENT_ID` int(11) NOT NULL,
    `EVENT_NAME` varchar(255) NOT NULL,
    `EVENT_DATE` date NOT NULL,
    `EVENT_DESCRIPTION` varchar(255) NOT NULL,
    `EVENT_LOCATION` varchar(255) NOT NULL,
    `EVENT_DESCRIPTION` varchar(255) NOT NULL,
    `EVENT_TYPE` varchar(255) NOT NULL,
    `EVENT_PRICE` int(11) NOT NULL,
    `EVENT_CAPACITY` int(11) NOT NULL,
    `EVENT_EMPLOYEE_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for LOCATION
-- ----------------------------
CREATE TABLE `LOCATION` (
    `LOCATION_ID` int(11) NOT NULL,
    `LOCATION_STREET` varchar(255) NOT NULL,
    `LOCATION_CITY` varchar(255) NOT NULL,
    `LOCATION_ZIPCODE` varchar(255) NOT NULL,
    `LOCATION_COUNTRY` varchar(255) NOT NULL,
    `LOCATION_COMMENT` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for PLAYLIST
-- ----------------------------
CREATE TABLE `PLAYLIST` (
    `PLAYLIST_NAME` varchar(255) NOT NULL,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for SONG
-- ----------------------------
CREATE TABLE `SONG` (
    `SONG_CD_NUMBER` int(11) NOT NULL,
    `SONG_TRACK_NUMBER` int(11) NOT NULL,
    `SONG_TITLE` varchar(255) NOT NULL,
    `SONG_ARTIST` varchar(255) NOT NULL,
    `SONG_DURATION` int(11) NOT NULL,
    `SONG_GENRE` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for THEME
-- ----------------------------
CREATE TABLE `THEME` (
    `THEME_NAME` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;





-- ----------------------------
-- Table structure for users
-- ----------------------------
CREATE TABLE `users` (
  `Login` varchar(20) NOT NULL,
  `Pass` varchar(20) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = latin1;