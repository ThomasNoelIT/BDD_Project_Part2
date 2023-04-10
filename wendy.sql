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
    `CD_NUMBER` int(11) CHECK (CD_NUMBER > 0),
    `TITLE` varchar(255) CHECK (LEN(TITLE) > 0 AND LEN(TITLE) < 255)),
    `PRODUCER` varchar(255) NOT NULL CHECK (LEN(PRODUCER) > 0 AND LEN(PRODUCER) < 255)),
    `YEAR` int(5) NOT NULL CHECK (YEAR >= 1982),
    `COPIES` int(11) NOT NULL CHECK (COPIES >= 0),
    PRIMARY KEY (`CD_NUMBER`,`TITLE`),
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `CD` (
    `CD_NUMBER`,
    `TITLE`,
    `PRODUCER`,
    `YEAR`,
    `COPIES`
  )
VALUES (
    '1',
    'Ray of Light',
    'William Orbit',
    '1998',
    '2'
  ),
  (
    '2',
    'The Velvet Rope',
    'Jimmy Jam and Terry Lewis',
    '1997',
    '3'
  ),
  (
    '3',
    'Post,
    'Björk',
    '1995',
    '3'
  ),
  (
    '4',
    'The Queen Is Dead',
    'The Smiths, Morrissey and Johnny Marr',
    '1986',
    '3'
  ),
  (
    '5',
    'Stripped,
    'Scott Storch and Linda Perry',
    '2002',
    '3'
  ),
  (
    '6',
    '...Baby On More Time',
    'Max Martin and Rami Yacoub',
    '1999',
    '2'
  );

-- ----------------------------
-- Table structure for CLIENT
-- ----------------------------
CREATE TABLE `CLIENT` (
    `CLIENT_NUMBER` int(11) CHECK (CLIENT_NUMBER > 0),
    `FIRST_NAME` varchar(255) CHECK (LEN(FIRST_NAME) > 0 AND LEN(FIRST_NAME) < 255)),
    `LAST_NAME` varchar(255) CHECK (LEN(LAST_NAME) > 0 AND LEN(LAST_NAME) < 255)),
    `EMAIL_ADDRESS` varchar(255) UNIQUE CHECK (EMAIL_ADDRESS LIKE '%@%.%'),
    `PHONE_NUMBER` varchar(12) UNIQUE CHECK (PHONE_NUMBER LIKE '___-____-__'),
    PRIMARY KEY (`CLIENT_NUMBER`),
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `CLIENT` (
    `CLIENT_NUMBER`,
    `FIRST_NAME`,
    `LAST_NAME`,
    `EMAIL_ADDRESS`,
    `PHONE_NUMBER`
  )
  VALUES (
    '1',
    'Madaline',
    'Perkins',
    'm.perkins@randatmail.com',
    '510-2847-58'
  ),
  (
    '3',
    'Sydney',
    'Myers',
    's.myers@randatmail.com',
    '494-8945-49'
  ),
  (
    '5',
    'Vincent',
    'Bailey',
    'v.bailey@randatmail.com',
    '370-4019-69'
  ),
  (
    '7',
    'Thomas',
    'Nelson',
    't.nelson@randatmail.com',
    '926-5744-25'
  ),
  (
    '9',
    'Lydia',
    'Hamilton',
    'l.hamilton@randatmail.com',
    '502-0443-48'
  );

-- ----------------------------
-- Relationship structure for CONTAINS
-- ----------------------------
ALTER TABLE `CONTAINS`
    ADD CONSTRAINT `CONTIENT` FOREIGN KEY (`PLAYLIST`) REFERENCES `PLAYLIST` (`NAME`),
    ADD CONSTRAINT `EST_CONTENU` FOREIGN KEY (`CD_NUMBER`, `TRACK_NUMBER`) REFERENCES `SONG` (`CD_NUMBER`, `TRACK_NUMBER`),
    PRIMARY KEY (`PLAYLIST`, `CD_NUMBER`, `TRACK_NUMBER`);

--  ----------------------------
-- Table structure for DJ
-- ----------------------------
CREATE TABLE `DJ` (
    `DJ_ID` int(11) CHECK (DJ_ID > 0),
    FOREIGN KEY (`DJ_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for EMPLOYEE
-- ----------------------------
CREATE TABLE `EMPLOYEE` (
    `EMP_ID` int(11) CHECK (EMP_ID > 0),
    `FIRST_NAME` varchar(255) CHECK (LEN(FIRST_NAME) > 0 AND LEN(FIRST_NAME) < 255)),
    `LAST_NAME` varchar(255) CHECK (LEN(LAST_NAME) > 0 AND LEN(LAST_NAME) < 255)),
    PRIMARY KEY (`EMP_ID`)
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
    `EVENT_ID` int(11) CHECK (EVENT_ID > 0),
    `EVENT_NAME` varchar(255) NOT NULL CHECK (LEN(EVENT_NAME) > 0 AND LEN(EVENT_NAME) < 255)),
    `EVENT_DATE` date NOT NULL CHECK (EVENT_DATE like '____-__-__'), --ajouter check date de création de la société
    `EVENT_DESCRIPTION` varchar(255) NOT NULL CHECK (LEN(EVENT_DESCRIPTION) > 0 AND LEN(EVENT_DESCRIPTION) < 255)),
    'EVENT_ID_CLIENT' int(11) NOT NULL CHECK (EVENT_ID_CLIENT > 0),
    'EVENT_ID_MANAGER' int(11) NOT NULL CHECK (EVENT_ID_MANAGER > 0),
    'EVENT_ID_PLANNER' int(11) NOT NULL CHECK (EVENT_ID_PLANNER > 0),
    'EVENT_ID_DJ' int(11) NOT NULL CHECK (EVENT_ID_DJ > 0),
    'EVENT_THEME_NAME' varchar(255) NOT NULL CHECK (LEN(EVENT_THEME_NAME) > 0 AND LEN(EVENT_THEME_NAME) < 255)),
    'EVENT_TYPE' varchar(255) NOT NULL CHECK (LEN(EVENT_TYPE) > 0 AND LEN(EVENT_TYPE) < 255)),
    'EVENT_ID_LOCALISATION' int(11) CHECK (EVENT_ID_LOCALISATION >= 0),
    'EVENT_RENTAL_FEES' DECIMAL(11,2) CHECK (EVENT_RENTAL_FEES >= 0) CHECK ((EVENT_ID_LOCALISATION IS NULL AND EVENT_RENTAL_FEES IS NULL) OR (EVENT_RENTAL_FEES IS NOT NULL)),
    'EVENT_PLAYLIST_NAME' varchar(255) NOT NULL CHECK (LEN(EVENT_PLAYLIST_NAME) > 0 AND LEN(EVENT_PLAYLIST_NAME) < 255)),
    PRIMARY KEY (`EVENT_ID`),
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for EVENT_PLANNER
-- ----------------------------
CREATE TABLE `PLANNER` (
    `PLANNER_ID` int(11) CHECK (PLANNER_ID > 0),
    FOREIGN KEY (`PLANNER_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for GENRE
-- ----------------------------
CREATE TABLE GENRE (
  ID int(11) NOT NULL AUTO_INCREMENT CHECK (ID > 0),
  NAME varchar(255) NOT NULL CHECK (LEN(NAME) > 0 AND LEN(NAME) < 255)),
  PARENT_ID int(11) DEFAULT NULL,
  PRIMARY KEY (ID, NAME),
  CONSTRAINT FK_GENRE_PARENT FOREIGN KEY (PARENT_ID) REFERENCES GENRE (ID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for LOCALISATION
-- ----------------------------
CREATE TABLE `LOCALISATION` (
    `LOCALISATION_ID` int(11) CHECK (LOCALISATION_ID > 0),
    `LOCALISATION_STREET` varchar(255) NOT NULL CHECK (LEN(LOCALISATION_STREET) > 0 AND LEN(LOCALISATION_STREET) < 255)),
    `LOCALISATION_CITY` varchar(255) NOT NULL CHECK (LEN(LOCALISATION_CITY) > 0 AND LEN(LOCALISATION_CITY) < 255)),
    `LOCALISATION_ZIPCODE` int(11) NOT NULL CHECK (LOCALISATION_ZIPCODE LIKE '%____%'),
    `LOCALISATION_COUNTRY` varchar(255) NOT NULL CHECK (LEN(LOCALISATION_COUNTRY) > 0 AND LEN(LOCALISATION_COUNTRY) < 255)),
    `LOCALISATION_COMMENT` varchar(255) NOT NULL CHECK (LEN(LOCALISATION_COMMENT) > 0 AND LEN(LOCALISATION_COMMENT) < 255)),
    PRIMARY KEY (`LOCALISATION_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT TO `LOCALISATION` (
    `LOCALISATION_ID`,
    `LOCALISATION_STREET`,
    `LOCALISATION_CITY`,
    `LOCALISATION_ZIPCODE`,
    `LOCALISATION_COUNTRY`,
    `LOCALISATION_COMMENT`
  )
  VALUES 
  (
    '1',
    'Rue des Lilas',
    'Brussels',
    '1000',
    'Belgium',
    'Near the city center'
  ),
  (
    '1',
    'Avenue Louise',
    'Brussels',
    '1050',
    'Belgium',
    'High-end shopping district'
  ); --AJOUTER LES 4 AUTRES LIGNES

-- ----------------------------
-- Table structure for MANAGER
-- ----------------------------
CREATE TABLE `MANAGER` (
    `MANAGER_ID` int(11) CHECK (MANAGER_ID > 0),
    FOREIGN KEY (`MANAGER_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for PLAYLIST
-- ----------------------------
CREATE TABLE `PLAYLIST` (
    `PLAYLIST_NAME` varchar(255) CHECK (LEN(PLAYLIST_NAME) > 0),
    PRIMARY KEY (`PLAYLIST_NAME`),
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for SONG
-- ----------------------------
CREATE TABLE `SONG` (
    `SONG_CD_NUMBER` int(11) CHECK (SONG_CD_NUMBER > 0),
    `SONG_TRACK_NUMBER` int(11) CHECK (SONG_TRACK_NUMBER > 0),
    `SONG_TITLE` varchar(255) NOT NULL CHECK (LEN(SONG_TITLE) > 0 AND LEN(SONG_TITLE) < 255)),
    `SONG_ARTIST` varchar(255) NOT NULL CHECK (LEN(SONG_ARTIST) > 0 AND LEN(SONG_ARTIST) < 255)),
    `SONG_DURATION` int(11) NOT NULL CHECK (SONG_DURATION > 0),
    `SONG_GENRE` varchar(255) NOT NULL CHECK (LEN(SONG_GENRE) > 0 AND LEN(SONG_GENRE) < 255)),
    PRIMARY KEY (`SONG_TRACK_NUMBER`),
    FOREIGN KEY (`SONG_CD_NUMBER`) REFERENCES `CD` (`CD_NUMBER`) ON UPDATE CASCADE,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- Table structure for SPECIALISATION
-- ----------------------------
CREATE TABLE `SPECIALISATION` (
    'SPECIALISATION_ID_DJ' int(11) CHECK (SPECIALISATION_ID_DJ > 0),
    'SPECIALISATION_NAME_GENRE' varchar(255) CHECK (LEN(SPECIALISATION_NAME_GENRE) > 0 AND LEN(SPECIALISATION_NAME_GENRE) < 255)),
    FOREIGN KEY (`SPECIALISATION_ID_DJ`) REFERENCES `DJ` (`DJ_ID`) ON UPDATE CASCADE,
    FOREIGN KEY (`SPECIALISATION_NAME_GENRE`) REFERENCES `GENRE` (`GENRE_NAME`) ON UPDATE CASCADE,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*
-- ----------------------------
-- RELATIONSHIP structure for SPECIALIZES
-- ----------------------------
ALTER TABLE `SPECIALISATION`
    'SUBGENRE' varchar(255) NOT NULL,
    FOREIGN KEY (`GENRE`) REFERENCES `GENRE` (`GENRE_NAME`);*/
    /*ATTENTION GENRE SOUS GENRE*/


-- ----------------------------
-- RELATIONSHIP structure for SUITABLEFOR
-- ----------------------------
ALTER TABLE `SUITABLEFOR`
    'SUITABLEFOR_NAME_PLAYLIST' varchar(255) CHECK (LEN(SUITABLEFOR_NAME_PLAYLIST) > 0 AND LEN(SUITABLEFOR_NAME_PLAYLIST) < 255)),
    'SUITABLEFOR_NAME_THEME' varchar(255) CHECK (LEN(SUITABLEFOR_NAME_THEME) > 0 AND LEN(SUITABLEFOR_NAME_THEME) < 255)),
    FOREIGN KEY (`SUITABLEFOR_NAME_PLAYLIST`) REFERENCES `PLAYLIST` (`PLAYLIST_NAME`) ON UPDATE CASCADE,
    FOREIGN KEY (`SUITABLEFOR_NAME_THEME`) REFERENCES `THEME` (`THEME_NAME`) ON UPDATE CASCADE;


-- ----------------------------
-- RELATIONSHIP structure for SUPERVISION
-- ----------------------------
ALTER TABLE `SUPERVISION`
    'SUPERVISION_ID_MANAGER' int(11) CHECK (SUPERVISION_ID_MANAGER > 0),
    'SUPERVISION_ID_EMPLOYEE' int(11) CHECK (SUPERVISION_ID_EMPLOYEE > 0),
    FOREIGN KEY (`SUPERVISION_ID_MANAGER`) REFERENCES `MANAGER` (`MANAGER_ID`) ON UPDATE CASCADE,
    FOREIGN KEY (`SUPERVISION_ID_EMPLOYEE`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE;

-- ----------------------------
-- Table structure for THEME
-- ----------------------------
CREATE TABLE `THEME` (
    `THEME_NAME` varchar(255) CHECK (LEN(THEME_NAME) > 0 AND LEN(THEME_NAME) < 255)),
    PRIMARY KEY (`THEME_NAME`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


