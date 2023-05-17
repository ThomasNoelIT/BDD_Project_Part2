SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

/*LOAD DATA INFILE 'chemin/vers/fichier.csv'
INTO TABLE nom_de_la_table
FIELDS TERMINATED BY ',' ENCLOSED BY '"' LINES TERMINATED BY '\n'
(column1, column2, column3, ...)*/

-- ----------------------------
-- Table structure for CD
-- ----------------------------
CREATE TABLE `CD` (
    `CD_NUMBER` int(11) CHECK (CD_NUMBER > 0),
    `TITLE` varchar(255) CHECK (length(TITLE) >= 0 AND length(TITLE) <= 255),
    `PRODUCER` varchar(255) NOT NULL CHECK (length(PRODUCER) >= 0 AND length(PRODUCER) <= 255),
    `YEAR` int(5) NOT NULL CHECK (YEAR >= 1982),
    `COPIES` int(11) NOT NULL CHECK (COPIES >= 0),
    PRIMARY KEY (`CD_NUMBER`,`TITLE`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `CD` (`CD_NUMBER`,`TITLE`,`PRODUCER`,`YEAR`,`COPIES`)
VALUES
  ('1','Ray of Light','William Orbit','1998','2'),
  ('2','The Velvet Rope','Jimmy Jam and Terry Lewis','1997','3'),
  ('3','Post','Björk','1995','3'),
  ('4','The Queen Is Dead','The Smiths, Morrissey and Johnny Marr','1986','3'),
  ('5','Stripped','Scott Storch and Linda Perry','2002','3'),
  ('6','...Baby On More Time','Max Martin and Rami Yacoub','1999','2');

-- ----------------------------
-- Table structure for CLIENT
-- ----------------------------
CREATE TABLE `CLIENT` (
    `CLIENT_NUMBER` int(11) CHECK (CLIENT_NUMBER > 0),
    `FIRST_NAME` varchar(255) CHECK (length(FIRST_NAME) >= 0 AND length(FIRST_NAME) <= 255),
    `LAST_NAME` varchar(255) CHECK (length(LAST_NAME) >= 0 AND length(LAST_NAME) <= 255),
    `EMAIL_ADDRESS` varchar(255) unique CHECK (EMAIL_ADDRESS LIKE '%@%.%'),
    `PHONE_NUMBER` varchar(12) unique CHECK (PHONE_NUMBER LIKE '___-____-__'),
    PRIMARY KEY (`CLIENT_NUMBER`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `CLIENT` (`CLIENT_NUMBER`,`FIRST_NAME`,`LAST_NAME`,`EMAIL_ADDRESS`,`PHONE_NUMBER`)
VALUES
  ('1','Madaline','Perkins','m.perkins@randatmail.com','510-2847-58'),
  ('3','Sydney','Myers','s.myers@randatmail.com','494-8945-49'),
  ('5','Vincent','Bailey','v.bailey@randatmail.com','370-4019-69'),
  ('7','Thomas','Nelson','t.nelson@randatmail.com','926-5744-25'),
  ('9','Lydia','Hamilton','l.hamilton@randatmail.com','502-0443-48');
-- ----------------------------
-- Table structure for EMPLOYEE
-- ----------------------------
CREATE TABLE `EMPLOYEE` (
    `EMP_ID` int(11) CHECK (EMP_ID > 0),
    `FIRST_NAME` varchar(255) CHECK (length(FIRST_NAME) >= 0 AND length(FIRST_NAME) <= 255),
    `LAST_NAME` varchar(255) CHECK (length(LAST_NAME) >= 0 AND length(LAST_NAME) <= 255),
    PRIMARY KEY (`EMP_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `EMPLOYEE` (`EMP_ID`,`FIRST_NAME`,`LAST_NAME`)
VALUES
  ('1','Karen','McScream'),
  ('2','Ken','Bland'),
  ('3','David','Tutera'),
  ('4','Mindy','Weiss'),
  ('5','Preston','Baily'),
  ('6','Colin','Cowie'),
  ('7','Paris','Hilton'),
  ('8','Brian','Firkus'),
  ('9','Sonny John','Moore'),
  ('10','Tijs Michiel','Verwest');

-- ----------------------------
-- Table structure for EVENT
-- ----------------------------
CREATE TABLE `EVENT` (
    `EVENT_ID` int(11) CHECK (EVENT_ID > 0),
    `EVENT_NAME` varchar(255) NOT NULL CHECK (length(EVENT_NAME) >= 0 AND length(EVENT_NAME) <= 255),
    `EVENT_DATE` date NOT NULL CHECK (EVENT_DATE >= '2020-01-01'),
    `EVENT_DESCRIPTION` varchar(255) CHECK (length(EVENT_DESCRIPTION) >= 0 AND length(EVENT_DESCRIPTION) <= 255),
    `EVENT_ID_CLIENT` int(11) NOT NULL CHECK (EVENT_ID_CLIENT > 0),
    `EVENT_ID_MANAGER` int(11) NOT NULL CHECK (EVENT_ID_MANAGER > 0),
    `EVENT_ID_PLANNER` int(11) NOT NULL CHECK (EVENT_ID_PLANNER > 0),
    `EVENT_ID_DJ` int(11) NOT NULL CHECK (EVENT_ID_DJ > 0),
    `EVENT_THEME_NAME` varchar(255) NOT NULL CHECK (length(EVENT_THEME_NAME) >= 0 AND length(EVENT_THEME_NAME) <= 255),
    `EVENT_TYPE` varchar(255) NOT NULL CHECK (length(EVENT_TYPE) >= 0 AND length(EVENT_TYPE) <= 255),
    `EVENT_ID_LOCATION` int(11) CHECK (EVENT_ID_LOCATION >= 0),
    `EVENT_RENTAL_FEES` DECIMAL(11,2) CHECK (EVENT_RENTAL_FEES >= 0),
    CONSTRAINT `EVENT_RENTAL_FEES_check` CHECK ((EVENT_ID_LOCATION IS NULL AND EVENT_RENTAL_FEES IS NULL) OR (EVENT_RENTAL_FEES IS NOT NULL)),
    `EVENT_PLAYLIST_NAME` varchar(255) NOT NULL,
    CHECK (LENGTH(EVENT_PLAYLIST_NAME) >= 0 AND LENGTH(EVENT_PLAYLIST_NAME) <= 255),
    PRIMARY KEY (`EVENT_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `EVENT` (`EVENT_ID`,`EVENT_NAME`,`EVENT_DATE`,`EVENT_DESCRIPTION`,`EVENT_ID_CLIENT`,`EVENT_ID_MANAGER`,
    `EVENT_ID_PLANNER`,`EVENT_ID_DJ`,`EVENT_THEME_NAME`,`EVENT_TYPE`,`EVENT_ID_LOCATION`,`EVENT_RENTAL_FEES`,
    `EVENT_PLAYLIST_NAME`)
VALUES 
  ('1','Madeline`s Divorce Party Part I','2023-04-01',
    'Madeline want to celebrate her divorce and party hard. On the first day, she want to feel a bit emotional and wants a darker theme.','1','1','3','7',
    'Vampires','Divorce','3','1500','Vampire Mood'),
  ('2','Vincent`s Birthday Party','2023-04-01','','5','1','4','8','Lord of the Rings','Birthday','1','950','Fantasy 2'),
  ('3','Madeline`s Divorce Party Part II','2023-04-03',
    'Madeline want to celebrate her divorce and party hard. On the second day, she want to get back on her feet with a tropical theme. We need lots of balloons
    to brighten up the place.','1','2','5','9','Tropical','Divorce','3','1000','Summer Vibes'),
  ('4','Cynthia`s Goodbye Party','2023-04-03','Lydia wants to organise a goodbye party for her good friend Cynthia.','9','2','6','10','Tropical','Goodbye Party',
    '2','9000',''),
  ('5','Mother`s Birthday Party','2023-04-05','Sydney want`s to organize a suprise party for her daugher who`s really into vampires.','3','1','3','8','Vampires',
    'Birthday','','','Spooky'),
  ('6','Cynthia`s Goodbye Party','2023-04-03','Lydia wants to organise a goodbye party for her good friend Cynthia.','9','2','6','10','Tropical','Goodbye Party',
    '2','9000',''),
  ('7','Mother`s Birthday Party','2023-04-05','Sydney want`s to organize a suprise party for her daugher who`s really into vampires.','3','1','3','8','Vampires',
    'Birthday','','','Basic Playlist');

-- ----------------------------
-- Table structure for MANAGER
-- ----------------------------
CREATE TABLE `MANAGER` (
    `MANAGER_ID` int(11),
    FOREIGN KEY (`MANAGER_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT INTO `MANAGER` (`MANAGER_ID`)
VALUES
  ('1'),
  ('2');

--  ----------------------------
-- Table structure for DJ
-- ----------------------------
CREATE TABLE `DJ` (
    `DJ_ID` int(11),
    FOREIGN KEY (`DJ_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `DJ` (`DJ_ID`)
VALUES
  ('7'),
  ('8'),
  ('9'),
  ('10');

-- ----------------------------
-- Table structure for EVENT_PLANNER
-- ----------------------------
CREATE TABLE `PLANNER` (
    `PLANNER_ID` int(11),
    FOREIGN KEY (`PLANNER_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT INTO `PLANNER` (`PLANNER_ID`)
VALUES 
  ('3'),
  ('4'),
  ('5'),
  ('6');

-- ----------------------------
-- Table structure for GENRE
-- ----------------------------
/*CREATE TABLE GENRE (
  `ID_GENRE` int(11) AUTO_INCREMENT,
  `NAME_GENRE` varchar(255) NOT NULL CHECK((length(NAME_GENRE) >= 0 AND length(NAME_GENRE) <= 255)),
  `PARENT_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (ID_GENRE, NAME_GENRE),
  CONSTRAINT FK_GENRE_PARENT FOREIGN KEY (PARENT_ID) REFERENCES GENRE (ID_GENRE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;*/

CREATE TABLE GENRE(
    NAME_GENRE VARCHAR(255) NOT NULL,
    PRIMARY KEY (NAME_GENRE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `GENRE` (`NAME_GENRE`)
VALUES
  ('Pop'),
  ('Rock'),
  ('Dance'),
  ('Hip Hop'),
  ('Electronic'),
  ('Jazz'),
  ('Blues'),
  ('Country'),
  ('Classical'),
  ('Folk'),
  ('Metal'),
  ('Electronic Pop'),
  ('Art Pop'),
  ('Indie Rock'),
  ('Trip Hop'),
  ('Dance Pop'),
  ('R&B'),
  ('Heavy Metal'),
  ('House'),
  ('Bluegrass'),
  ('Indie folk'),
  ('Rap'),
  ('Pop rock');

-- ----------------------------
-- Table structure for LOCATION
-- ----------------------------
CREATE TABLE `LOCATION` (
    `LOCATION_ID` int(11) CHECK (LOCATION_ID > 0),
    `LOCATION_STREET` varchar(255) NOT NULL CHECK (length(LOCATION_STREET) >= 0 AND length(LOCATION_STREET) <= 255),
    `LOCATION_CITY` varchar(255) NOT NULL CHECK (length(LOCATION_CITY) >= 0 AND length(LOCATION_CITY) <= 255),
    `LOCATION_ZIPCODE` int(11) NOT NULL CHECK (LOCATION_ZIPCODE LIKE '%____%'),
    `LOCATION_COUNTRY` varchar(255) NOT NULL CHECK (length(LOCATION_COUNTRY) >= 0 AND length(LOCATION_COUNTRY) <= 255),
    `LOCATION_COMMENT` varchar(255) NOT NULL CHECK (length(LOCATION_COMMENT) >= 0 AND length(LOCATION_COMMENT) <= 255),
    PRIMARY KEY (`LOCATION_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `LOCATION` (`LOCATION_ID`,`LOCATION_STREET`,`LOCATION_CITY`,`LOCATION_ZIPCODE`,`LOCATION_COUNTRY`,`LOCATION_COMMENT`)
VALUES
  ('1','Rue des Lilas','Brussels','1000','Belgium','Near the city center'),
  ('2','Avenue Louise','Brussels','1050','Belgium','High-end shopping district'),
  ('3','Rue des Bouchers','Brussels','1000','Belgium','Famous restaurant street'),
  ('4','Quai des Charbonnages','Antwerp','2000','Belgium','On the waterfront'),
  ('5','Grand-Place','Tournai','7500','Belgium','Historic town center'),
  ('6','Chaussée de Louvain','Leuven','3000','Belgium','University district');

-- ----------------------------
-- Table structure for PLAYLIST
-- ----------------------------
CREATE TABLE `PLAYLIST` (
    `PLAYLIST_NAME` varchar(255) CHECK (length(PLAYLIST_NAME) >= 0 AND length(PLAYLIST_NAME) <= 255),
    PRIMARY KEY (`PLAYLIST_NAME`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT INTO `PLAYLIST` (`PLAYLIST_NAME`)
VALUES 
  ('Vampire Mood'),
  ('Spooky'),
  ('Fantasy 1'),
  ('Fantasy 2'),
  ('Summer Vibes'),
  ('Beach'),
  ('Generic Playlist'),
  ('Basic Playlist');

/*à revoir*/
-- ----------------------------
-- Table structure for SONG
-- ----------------------------
CREATE TABLE `SONG` (
    `SONG_CD_NUMBER` int(11),
    `SONG_TRACK_NUMBER` int(11) CHECK (SONG_TRACK_NUMBER >= 0),
    `SONG_TITLE` varchar(255) NOT NULL CHECK (length(SONG_TITLE) >= 0 AND length(SONG_TITLE) <= 255),
    `SONG_ARTIST` varchar(255) NOT NULL CHECK (length(SONG_ARTIST) >= 0 AND length(SONG_ARTIST) <= 255),
    `SONG_DURATION` TIME NOT NULL CHECK ((`SONG_DURATION` >= '00:00:00') AND (`SONG_DURATION` <= '99:59:59')),
    `SONG_GENRE` varchar(255) NOT NULL CHECK (length(SONG_GENRE) >= 0 AND length(SONG_GENRE) <= 255),
    PRIMARY KEY (`SONG_TRACK_NUMBER`,SONG_CD_NUMBER),
    FOREIGN KEY (`SONG_CD_NUMBER`) REFERENCES `CD` (`CD_NUMBER`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT INTO `SONG` (`SONG_CD_NUMBER`,`SONG_TRACK_NUMBER`,`SONG_TITLE`,`SONG_ARTIST`,`SONG_DURATION`,`SONG_GENRE`)
VALUES 
  ('1','2','Swim','Madonna','00:04:00','Pop'),
  ('1','4','Candy Perfume Girl','Madonna','00:04:36','Electronic Pop'),
  ('1','8','Shanti/Ashtangi','Madonna','00:04:29','Electronic Pop'),
  ('1','11','To Have and Not to Hold','Madonna','00:05:23','Electronic Pop'),
  ('2','2','You','Janet Jackson','00:04:42','Trip Hop'),
  ('2','5','Together Again','Janet Jackson','00:05:01','Dance Pop'),
  ('2','8','Special','Janet Jackson','00:04:57','R&B'),
  ('3','1','Army of Me','Björk','00:03:54','Art Pop'),
  ('3','5','It`s Oh So Quiet','Björk','00:03:38','Art Pop'),
  ('3','8','I Miss You','Björk','00:04:04','Art Pop'),
  ('4','1','The Queen is Dead','The Smiths','00:06:24','Rock'),
  ('4','3','I Know It`s Over','The Smiths','00:05:49','Indie Rock'),
  ('4','7','The Boy with the Thorn in His Side','The Smiths','00:03:16','Indie Rock'),
  ('4','9','There Is a Light That Never Goes Out','The Smiths','00:04:03','Indie Rock'),
  ('4','10','Some Girls Are Bigger Than Others','The Smiths','00:03:14','Rock'),
  ('5','2','Beautiful','Christina Aguilera','00:04:00','Pop'),
  ('5','4','Cruz','Christina Aguilera','00:03:49','Pop'),
  ('5','10','Keep on Singin` My Song','Christina Aguilera','00:06:31','Pop'),
  ('6','1','...Baby One More Time','Britney Spears','00:03:30','Pop'),
  ('6','3','Sometimes','Britney Spears','00:04:05','Pop'),
  ('6','6','From the Bottom of My Broken Heart','Britney Spears','00:05:00', 'Pop');



-- ----------------------------
-- Table structure for THEME
-- ----------------------------
CREATE TABLE `THEME` (
    `THEME_NAME` varchar(255) CHECK (length(THEME_NAME) >= 0 AND length(THEME_NAME) <= 255),
    PRIMARY KEY (`THEME_NAME`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `THEME` (`THEME_NAME`)
VALUES 
  ('Vampires'),
  ('Lord of the Rings'),
  ('Tropical'),
  ('Mean Girls'),
  ('Clueless'),
  ('Matrix');

-- ----------------------------
-- Relationship structure for CONTAINS
-- ----------------------------
CREATE TABLE `CONTAINS`(
  `CONTAINS_PLAYLIST` varchar(255),
  `CONTAINS_TRACK_NUMBER` int(11),
  `CONTAINS_CD_NUMBER` int(11),
  FOREIGN KEY (`CONTAINS_PLAYLIST`) REFERENCES `PLAYLIST` (`PLAYLIST_NAME`) ON UPDATE CASCADE,
  FOREIGN KEY (`CONTAINS_TRACK_NUMBER`,`CONTAINS_CD_NUMBER`) REFERENCES `SONG` ( `SONG_TRACK_NUMBER`,`SONG_CD_NUMBER`) ON UPDATE CASCADE,
  PRIMARY KEY (`CONTAINS_PLAYLIST`, `CONTAINS_CD_NUMBER`, `CONTAINS_TRACK_NUMBER`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `CONTAINS`(`CONTAINS_PLAYLIST`,`CONTAINS_TRACK_NUMBER`,`CONTAINS_CD_NUMBER`)
VALUES
  ('Vampire Mood','1','4'),
  ('Vampire Mood','7','4'),
  ('Vampire Mood','3','4'),
  ('Spooky','1','3'),
  ('Spooky','5','3'),
  ('Spooky','8','3'),
  ('Fantasy 1','2','1'),
  ('Fantasy 1','4','1'),
  ('Fantasy 1','8','1'),
  ('Fantasy 2','2','2'),
  ('Fantasy 2','5','2'),
  ('Fantasy 2','8','2'),
  ('Summer Vibes','2','5'),
  ('Summer Vibes','4','5'),
  ('Summer Vibes','10','5'),
  ('Beach','1','6'),
  ('Beach','3','6'),
  ('Beach','6','6'),
  ('Generic Playlist','2','1'),
  ('Generic Playlist','5','2'),
  ('Generic Playlist','8','3'),
  ('Generic Playlist','1','4'),
  ('Generic Playlist','2','5'),
  ('Basic Playlist','1','6'),
  ('Basic Playlist','3','4'),
  ('Basic Playlist','8','2');

-- ----------------------------
-- RELATIONSHIP structure for SPECIALISATION
-- ----------------------------
CREATE TABLE SPECIALISATION (
SPECIALISATION_ID_DJ int(11),
SPECIALISATION_NAME_GENRE varchar(255),
FOREIGN KEY (SPECIALISATION_ID_DJ) REFERENCES DJ (DJ_ID) ON UPDATE CASCADE,
FOREIGN KEY (SPECIALISATION_NAME_GENRE) REFERENCES GENRE (NAME_GENRE) ON UPDATE CASCADE,
PRIMARY KEY (SPECIALISATION_ID_DJ, SPECIALISATION_NAME_GENRE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO SPECIALISATION(SPECIALISATION_ID_DJ,SPECIALISATION_NAME_GENRE)
VALUES
  ('7','Electronic Pop'),
  ('7','Dance Pop'),
  ('7','Trip Hop'),
  ('8','Metal'),
  ('9','Indie Rock'),
  ('9','Art Pop'),
  ('10','R&B'),
  ('10','House'),
  ('10','Pop');
-- ----------------------------
-- RELATIONSHIP structure for SPECIALIZES
-- ----------------------------
CREATE TABLE `SPECIALIZES`(
    `SPECIALIZES_NAME_SUBGENRE` varchar(255) CHECK (length(SPECIALIZES_NAME_SUBGENRE) >= 0 AND length(SPECIALIZES_NAME_SUBGENRE) <= 255),
    `SPECIALIZES_NAME_GENRE` varchar(255) CHECK (length(SPECIALIZES_NAME_GENRE) >= 0 AND length(SPECIALIZES_NAME_GENRE) <= 255),
    PRIMARY KEY (`SPECIALIZES_NAME_GENRE`, `SPECIALIZES_NAME_SUBGENRE`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `SPECIALIZES`(`SPECIALIZES_NAME_SUBGENRE`,`SPECIALIZES_NAME_GENRE`)
VALUES
  ('Pop rock','Pop'),
  ('Rap','Hip-hop'),
  ('House','Electronic'),
  ('Bluegrass','Country'),
  ('Indie folk','Folk'),
  ('Heavy Metal','Metal'),
  ('Electronic Pop','Pop'),
  ('Electronic Pop','Electronic'),
  ('Art Pop','Pop'),
  ('Indie Rock','Rock'),
  ('Trip Hop','Dance'),
  ('Trip Hop','Hip Hop'),
  ('Dance Pop','Pop'),
  ('Dance Pop','Dance');

-- ----------------------------
-- RELATIONSHIP structure for SUITABLEFOR
-- ----------------------------
CREATE TABLE `SUITABLEFOR`(
  `SUITABLEFOR_NAME_THEME` varchar(255),
  `SUITABLEFOR_NAME_PLAYLIST` varchar(255),
  FOREIGN KEY (`SUITABLEFOR_NAME_THEME`) REFERENCES `THEME` (`THEME_NAME`) ON UPDATE CASCADE,
  FOREIGN KEY (`SUITABLEFOR_NAME_PLAYLIST`) REFERENCES `PLAYLIST` (`PLAYLIST_NAME`) ON UPDATE CASCADE,
  PRIMARY KEY (`SUITABLEFOR_NAME_THEME`,`SUITABLEFOR_NAME_PLAYLIST`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `SUITABLEFOR`(`SUITABLEFOR_NAME_THEME`,`SUITABLEFOR_NAME_PLAYLIST`)
VALUES
  ('Vampires','Vampire Mood'),
  ('Vampires','Spooky'),
  ('Vampires','Fantasy 1'),
  ('Lord of the Rings','Fantasy 1'),
  ('Lord of the Rings','Fantasy 2'),
  ('Mean Girls','Generic Playlist'),
  ('Clueless','Generic Playlist'),
  ('Mean Girls','Basic Playlist'),
  ('Tropical','Summer Vibes'),
  ('Tropical','Beach');

-- ----------------------------
-- RELATIONSHIP structure for SUPERVISION
-- ----------------------------
CREATE TABLE `SUPERVISION`(
    `SUPERVISION_ID_MANAGER` int(11),
    `SUPERVISION_ID_EMPLOYEE` int(11),
    FOREIGN KEY (`SUPERVISION_ID_MANAGER`) REFERENCES `MANAGER` (`MANAGER_ID`) ON UPDATE CASCADE,
    FOREIGN KEY (`SUPERVISION_ID_EMPLOYEE`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE,
    PRIMARY KEY (`SUPERVISION_ID_EMPLOYEE`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `SUPERVISION`(`SUPERVISION_ID_MANAGER`,`SUPERVISION_ID_EMPLOYEE`)
VALUES
  ('1','3'),
  ('1','4'),
  ('1','7'),
  ('1','8'),
  ('2','5'),
  ('2','6'),
  ('2','9'),
  ('2','10');

-- ------------------
-- table structure for USER
-- ------------------
CREATE TABLE `users` (
  `Login` varchar(20) NOT NULL,
  `Pass` varchar(20) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = latin1;

INSERT INTO `users` (`Login`, `Pass`)
VALUES
  ('Pierre', 'incorrect'),
  ('Sam', 'motdepasse'),
  ('willow', 'pill'),
  ('lady', 'camden');

LOAD DATA INFILE '/docker-entrypoint-initdb.d/users.csv' INTO TABLE `users` FIELDS TERMINATED BY ',' ENCLOSED BY '"' IGNORE 1 ROWS;
