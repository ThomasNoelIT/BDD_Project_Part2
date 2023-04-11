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
    `TITLE` varchar(255) CHECK (length(TITLE) > 0 AND length(TITLE) < 255),
    `PRODUCER` varchar(255) NOT NULL CHECK (length(PRODUCER) > 0 AND length(PRODUCER) < 255),
    `YEAR` int(5) NOT NULL CHECK (YEAR >= 1982),
    `COPIES` int(11) NOT NULL CHECK (COPIES >= 0),
    PRIMARY KEY (`CD_NUMBER`,`TITLE`)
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
    'Post',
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
    'Stripped',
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
    `FIRST_NAME` varchar(255) CHECK (length(FIRST_NAME) > 0 AND length(FIRST_NAME) < 255),
    `LAST_NAME` varchar(255) CHECK (length(LAST_NAME) > 0 AND length(LAST_NAME) < 255),
    `EMAIL_ADDRESS` varchar(255) CHECK (EMAIL_ADDRESS LIKE '%@%.%'), /*unique*/
    `PHONE_NUMBER` varchar(12) CHECK (PHONE_NUMBER LIKE '___-____-__'), /*unique*/
    PRIMARY KEY (`CLIENT_NUMBER`)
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
-- Table structure for EMPLOYEE
-- ----------------------------
CREATE TABLE `EMPLOYEE` (
    `EMP_ID` int(11) CHECK (EMP_ID > 0),
    `FIRST_NAME` varchar(255) CHECK (length(FIRST_NAME) > 0 AND length(FIRST_NAME) < 255),
    `LAST_NAME` varchar(255) CHECK (length(LAST_NAME) > 0 AND length(LAST_NAME) < 255),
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
  ),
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
    `EVENT_NAME` varchar(255) NOT NULL CHECK (length(EVENT_NAME) > 0 AND length(EVENT_NAME) < 255),
    `EVENT_DATE` date NOT NULL, /*CHECK ('EVENT_DATE like ` ____-__-__`'), /*ajouter check date de création de la société*/
    `EVENT_DESCRIPTION` varchar(255) CHECK (length(EVENT_DESCRIPTION) >= 0 AND length(EVENT_DESCRIPTION) < 255),
    `EVENT_ID_CLIENT` int(11) NOT NULL CHECK (EVENT_ID_CLIENT > 0),
    `EVENT_ID_MANAGER` int(11) NOT NULL CHECK (EVENT_ID_MANAGER > 0),
    `EVENT_ID_PLANNER` int(11) NOT NULL CHECK (EVENT_ID_PLANNER > 0),
    `EVENT_ID_DJ` int(11) NOT NULL CHECK (EVENT_ID_DJ > 0),
    `EVENT_THEME_NAME` varchar(255) NOT NULL /*CHECK (length(EVENT_THEME_NAME) > 0 AND length(EVENT_THEME_NAME) < 255)*/,
    `EVENT_TYPE` varchar(255) NOT NULL /*CHECK (length(EVENT_TYPE) > 0 AND length(EVENT_TYPE) < 255)*/,
    `EVENT_ID_LOCALISATION` int(11) /*CHECK (EVENT_ID_LOCALISATION >= 0)*/,
    `EVENT_RENTAL_FEES` DECIMAL(11,2) /*CHECK (EVENT_RENTAL_FEES >= 0) CHECK ((EVENT_ID_LOCALISATION IS NULL AND EVENT_RENTAL_FEES IS NULL) OR (EVENT_RENTAL_FEES IS NOT NULL))*/,
    `EVENT_PLAYLIST_NAME` varchar(255) NOT NULL /*CHECK (length(EVENT_PLAYLIST_NAME) > 0 AND length(EVENT_PLAYLIST_NAME) < 255)*/,
    PRIMARY KEY (`EVENT_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `EVENT` (
    `EVENT_ID`,
    `EVENT_NAME`,
    `EVENT_DATE`,
    `EVENT_DESCRIPTION`,
    `EVENT_ID_CLIENT`,
    `EVENT_ID_MANAGER`,
    `EVENT_ID_PLANNER`,
    `EVENT_ID_DJ`,
    `EVENT_THEME_NAME`,
    `EVENT_TYPE`,
    `EVENT_ID_LOCALISATION`,
    `EVENT_RENTAL_FEES`,
    `EVENT_PLAYLIST_NAME`
  )
VALUES (
    '1',
    'Madeline`s Divorce Party Part I',
    '2023-04-01',
    'Madeline want to celebrate her divorce and party hard. On the first day, she want to feel a bit emotional and wants a darker theme.',
    '1',
    '1',
    '3',
    '7',
    'Vampires',
    'Divorce',
    '3',
    '1500',
    'Vampire Mood'
  ),
  (
    '2',
    'Vincent`s Birthday Party',
    '2023-04-01',
    '',
    '5',
    '1',
    '4',
    '8',
    'Lord of the Rings',
    'Birthday',
    '1',
    '950',
    'Fantasy 2'
  ),
  (
    '3',
    'Madeline`s Divorce Party Part II',
    '2023-04-03',
    'Madeline want to celebrate her divorce and party hard. On the second day, she want to get back on her feet with a tropical theme. We need lots of balloons to brighten up the place.',
    '1',
    '2',
    '5',
    '9',
    'Tropical',
    'Divorce',
    '3',
    '1000',
    'Summer Vibes'
  ),
  (
    '4',
    'Cynthia`s Goodbye Party',
    '2023-04-03',
    'Lydia wants to organise a goodbye party for her good friend Cynthia.',
    '9',
    '2',
    '6',
    '10',
    'Tropical',
    'Goodbye Party',
    '2',
    '9000',
    ''
  ),
  (
    '5',
    'Mother`s Birthday Party',
    '2023-04-05',
    'Sydney want`s to organize a suprise party for her daugher who`s really into vampires.',
    '3',
    '1',
    '3',
    '8',
    'Vampires',
    'Birthday',
    '',
    '',
    'Spooky'
  );

--  ----------------------------
-- Table structure for DJ
-- ----------------------------
CREATE TABLE `DJ` (
    `DJ_ID` int(11) /*CHECK (DJ_ID > 0)*/,
    FOREIGN KEY (`DJ_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `DJ` (
    `DJ_ID`
  )
  VALUES (
    '7'
  ),
  (
    '8'
  ),
  (
    '9'
  ),
  (
    '10'
  );

-- ----------------------------
-- Table structure for EVENT_PLANNER
-- ----------------------------
CREATE TABLE `PLANNER` (
    `PLANNER_ID` int(11) /*CHECK (PLANNER_ID > 0)*/,
    FOREIGN KEY (`PLANNER_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT INTO `PLANNER` (
    `PLANNER_ID`
  )
  VALUES (
    '3'
  ),
  (
    '4'
  ),
  (
    '5'
  ),
  (
    '6'
  );

-- ----------------------------
-- Table structure for GENRE
-- ----------------------------
CREATE TABLE GENRE (
  `ID_GENRE` int(11) AUTO_INCREMENT /*CHECK (ID_GENRE > 0)*/,
  `NAME_GENRE` varchar(255) NOT NULL /*CHECK((length(NAME_GENRE) > 0 AND length(NAME_GENRE) < 255))*/,
  `PARENT_ID` int(11) DEFAULT NULL,
  PRIMARY KEY (ID_GENRE, NAME_GENRE),
  CONSTRAINT FK_GENRE_PARENT FOREIGN KEY (PARENT_ID) REFERENCES GENRE (ID_GENRE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `GENRE` (
    `NAME_GENRE`
  )
  VALUES (
    'Pop'
  ),
  (
    'Rock'
  ),
  (
    'Dance'
  ),
  (
    'Hip Hop'
  ),
  (
    'Electronic'
  ),
  (
    'Jazz'
  ),
  (
    'Blues'
  ),
  (
    'Country'
  ),
  (
    'Classical'
  ),
  (
    'Folk'
  ),
  (
    'Metal'
  ),
  (
    'Electronic Pop'
  ),
  (
    'Art Pop'
  ),
  (
    'Indie Rock'
  ),
  (
    'Trip Hop'
  ),
  (
    'Dance Pop'
  ),
  (
    'R&B'
  ),
  (
    'Heavy Metal'
  ),
  (
    'House'
  ),
  (
    'Bluegrass'
  ),
  (
    'Indie folk'
  ),
  (
    'Rap'
  ),
  (
    'Pop rock'
  );

-- ----------------------------
-- Table structure for LOCALISATION
-- ----------------------------
CREATE TABLE `LOCALISATION` (
    `LOCALISATION_ID` int(11) CHECK (LOCALISATION_ID > 0),
    `LOCALISATION_STREET` varchar(255) NOT NULL CHECK (length(LOCALISATION_STREET) > 0 AND length(LOCALISATION_STREET) < 255),
    `LOCALISATION_CITY` varchar(255) NOT NULL CHECK (length(LOCALISATION_CITY) > 0 AND length(LOCALISATION_CITY) < 255),
    `LOCALISATION_ZIPCODE` int(11) NOT NULL CHECK (LOCALISATION_ZIPCODE LIKE '%____%'),
    `LOCALISATION_COUNTRY` varchar(255) NOT NULL CHECK (length(LOCALISATION_COUNTRY) > 0 AND length(LOCALISATION_COUNTRY) < 255),
    `LOCALISATION_COMMENT` varchar(255) NOT NULL CHECK (length(LOCALISATION_COMMENT) > 0 AND length(LOCALISATION_COMMENT) < 255),
    PRIMARY KEY (`LOCALISATION_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `LOCALISATION` (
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
    '2',
    'Avenue Louise',
    'Brussels',
    '1050',
    'Belgium',
    'High-end shopping district'
  ),
  (
    '3',
    'Rue des Bouchers',
    'Brussels',
    '1000',
    'Belgium',
    'Famous restaurant street'
  ),
  (
    '4',
    'Quai des Charbonnages',
    'Antwerp',
    '2000',
    'Belgium',
    'On the waterfront'
  ),
  (
    '5',
    'Grand-Place',
    'Tournai',
    '7500',
    'Belgium',
    'Historic town center'
  ),
  (
    '6',
    'Chaussée de Louvain',
    'Leuven',
    '3000',
    'Belgium',
    'University district'
  );

-- ----------------------------
-- Table structure for MANAGER
-- ----------------------------
CREATE TABLE `MANAGER` (
    `MANAGER_ID` int(11) /*CHECK (MANAGER_ID > 0)*/,
    FOREIGN KEY (`MANAGER_ID`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT INTO `MANAGER` (
    `MANAGER_ID`
  )
  VALUES (
    '1'
  ),
  (
    '2'
  );

-- ----------------------------
-- Table structure for PLAYLIST
-- ----------------------------
CREATE TABLE `PLAYLIST` (
    `PLAYLIST_NAME` varchar(255) CHECK (length(PLAYLIST_NAME) > 0),
    PRIMARY KEY (`PLAYLIST_NAME`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT INTO `PLAYLIST` (
    `PLAYLIST_NAME`
  )
  VALUES (
    'Vampire Mood'
  ),
  (
    'Spooky'
  ),
  (
    'Fantasy 1'
  ),
  (
    'Fantasy 2'
  ),
  (
    'Summer Vibes'
  ),
  (
    'Beach'
  ),
  (
    'Generic Playlist'
  ),
  (
    'Basic Playlist'
  );

/*à revoir*/
-- ----------------------------
-- Table structure for SONG
-- ----------------------------
CREATE TABLE `SONG` (
    `SONG_CD_NUMBER` int(11) /*CHECK (SONG_CD_NUMBER > 0)*/,
    `SONG_TRACK_NUMBER` int(11) CHECK (SONG_TRACK_NUMBER > 0),
    `SONG_TITLE` varchar(255) NOT NULL CHECK (length(SONG_TITLE) > 0 AND length(SONG_TITLE) < 255),
    `SONG_ARTIST` varchar(255) NOT NULL CHECK (length(SONG_ARTIST) > 0 AND length(SONG_ARTIST) < 255),
    `SONG_DURATION` int(11) NOT NULL CHECK (SONG_DURATION > 0) /*CHECK (SONG_DURATION LIKE '%:%:%')*/,
    `SONG_GENRE` varchar(255) NOT NULL CHECK (length(SONG_GENRE) > 0 AND length(SONG_GENRE) < 255),
    PRIMARY KEY (`SONG_TRACK_NUMBER`,SONG_CD_NUMBER),
    FOREIGN KEY (`SONG_CD_NUMBER`) REFERENCES `CD` (`CD_NUMBER`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
      
INSERT  INTO `SONG` (
    `SONG_CD_NUMBER`,
    `SONG_TRACK_NUMBER`,
    `SONG_TITLE`,
    `SONG_ARTIST`,
    `SONG_DURATION`,
    `SONG_GENRE`
  )
  VALUES 
  (
    '1',
    '2',
    'Swim',
    'Madonna',
    '4:00',
    'Pop'
  ),
  (
    '1',
    '4',
    'Candy Perfume Girl',
    'Madonna',
    '4:36',
    'Electronic Pop'
  ),
  (
    '1',
    '8',
    'Shanti/Ashtangi',
    'Madonna',
    '4:29',
    'Electronic Pop'
  ),
  (
    '1',
    '11',
    'To Have and Not to Hold',
    'Madonna',
    '5:23',
    'Electronic Pop'
  ),
  (
    '2',
    '2',
    'You',
    'Janet Jackson',
    '4:42',
    'Trip Hop'
  ),
  (
    '2',
    '5',
    'Together Again',
    'Janet Jackson',
    '5:01',
    'Dance Pop'
  ),
  (
    '2',
    '8',
    'Special',
    'Janet Jackson',
    '4:57',
    'R&B'
  ),
  (
    '3',
    '1',
    'Army of Me',
    'Björk',
    '3:54',
    'Art Pop'
  ),
  (
    '3',
    '5',
    'It`s Oh So Quiet',
    'Björk',
    '3:38',
    'Art Pop'
  ),
  (
    '3',
    '8',
    'I Miss You',
    'Björk',
    '4:04',
    'Art Pop'
  ),
  (
    '4',
    '1',
    'The Queen is Dead',
    'The Smiths',
    '6:24',
    'Rock'
  ),
  (
    '4',
    '3',
    'I Know It`s Over',
    'The Smiths',
    '5:49',
    'Indie Rock'
  ),
  (
    '4',
    '7',
    'The Boy with the Thorn in His Side',
    'The Smiths',
    '3:16',
    'Indie Rock'
  ),
  (
    '4',
    '9',
    'There Is a Light That Never Goes Out',
    'The Smiths',
    '4:03',
    'Indie Rock'
  ),
  (
    '4',
    '10',
    'Some Girls Are Bigger Than Others',
    'The Smiths',
    '3:14',
    'Rock'
  ),
  (
    '5',
    '2',
    'Beautiful',
    'Christina Aguilera',
    '4:00',
    'Pop'
  ),
  (
    '5',
    '4',
    'Cruz',
    'Christina Aguilera',
    '3:49',
    'Pop'
  ),
  (
    '5',
    '10',
    'Keep on Singin` My Song',
    'Christina Aguilera',
    '6:31',
    'Pop'
  ),
  (
    '6',
    '1',
    '...Baby One More Time',
    'Britney Spears',
    '3:30',
    'Pop'
  ),
  (
    '6',
    '3',
    'Sometimes',
    'Britney Spears',
    '4:05',
    'Pop'
  ),
  (
    '6',
    '6',
    'From the Bottom of My Broken Heart',
    'Britney Spears',
    '5:11',
    'Pop'
  );


-- ----------------------------
-- Table structure for THEME
-- ----------------------------
CREATE TABLE `THEME` (
    `THEME_NAME` varchar(255) CHECK (length(THEME_NAME) > 0 AND length(THEME_NAME) < 255),
    PRIMARY KEY (`THEME_NAME`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


INSERT INTO `THEME` (
    `THEME_NAME`
  )
  VALUES (
    'Vampires'
  ),
  (
    'Lord of the Rings'
  ),
  (
    'Tropical'
  ),
  (
    'Mean Girls'
  ),
  (
    'Clueless'
  ),
  (
    'Matrix'
  );

-- ----------------------------
-- RELATIONSHIP structure for SPECIALISATION
-- ----------------------------
CREATE TABLE `SPECIALISATION` (
    `SPECIALISATION_ID_DJ` int(11) /*CHECK (SPECIALISATION_ID_DJ > 0)*/,
    `SPECIALISATION_NAME_GENRE` varchar(255) /*CHECK (length(SPECIALISATION_NAME_GENRE) > 0 AND length(SPECIALISATION_NAME_GENRE) < 255)*/,
    FOREIGN KEY (`SPECIALISATION_ID_DJ`) REFERENCES `DJ` (`DJ_ID`) ON UPDATE CASCADE,
    /*FOREIGN KEY (`SPECIALISATION_NAME_GENRE`) REFERENCES `GENRE` (`NAME_GENRE`) ON UPDATE CASCADE,*/
    PRIMARY KEY (`SPECIALISATION_ID_DJ`, `SPECIALISATION_NAME_GENRE`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*
-- ----------------------------
-- RELATIONSHIP structure for SPECIALIZES
-- ----------------------------
CREATE TABLE `SPECIALISATION`
    `SUBGENRE` varchar(255) NOT NULL,
    FOREIGN KEY (`GENRE`) REFERENCES `GENRE` (`GENRE_NAME`);*/
    /*ATTENTION GENRE SOUS GENRE*/


-- ----------------------------
-- RELATIONSHIP structure for SUITABLEFOR
-- ----------------------------
CREATE TABLE `SUITABLEFOR`(
    `SUITABLEFOR_NAME_PLAYLIST` varchar(255) /*CHECK (length(SUITABLEFOR_NAME_PLAYLIST) > 0 AND length(SUITABLEFOR_NAME_PLAYLIST) < 255)*/,
    `SUITABLEFOR_NAME_THEME` varchar(255) /*CHECK (length(SUITABLEFOR_NAME_THEME) > 0 AND length(SUITABLEFOR_NAME_THEME) < 255)*/,
    FOREIGN KEY (`SUITABLEFOR_NAME_PLAYLIST`) REFERENCES `PLAYLIST` (`PLAYLIST_NAME`) ON UPDATE CASCADE,
    FOREIGN KEY (`SUITABLEFOR_NAME_THEME`) REFERENCES `THEME` (`THEME_NAME`) ON UPDATE CASCADE,
    PRIMARY KEY (`SUITABLEFOR_NAME_PLAYLIST`, `SUITABLEFOR_NAME_THEME`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ----------------------------
-- RELATIONSHIP structure for SUPERVISION
-- ----------------------------
CREATE TABLE `SUPERVISION`(
    `SUPERVISION_ID_MANAGER` int(11) /*CHECK (SUPERVISION_ID_MANAGER > 0)*/,
    `SUPERVISION_ID_EMPLOYEE` int(11) /*CHECK (SUPERVISION_ID_EMPLOYEE > 0)*/,
    FOREIGN KEY (`SUPERVISION_ID_MANAGER`) REFERENCES `MANAGER` (`MANAGER_ID`) ON UPDATE CASCADE,
    FOREIGN KEY (`SUPERVISION_ID_EMPLOYEE`) REFERENCES `EMPLOYEE` (`EMP_ID`) ON UPDATE CASCADE,
    PRIMARY KEY (`SUPERVISION_ID_EMPLOYEE`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- ----------------------------
-- Relationship structure for CONTAINS
-- ----------------------------
CREATE TABLE `CONTAINS`(
    `PLAYLIST` varchar(255) /*CHECK (length(PLAYLIST) > 0 AND length(PLAYLIST) < 255)*/,
    `CD_NUMBER` int(11) /*CHECK (CD_NUMBER > 0)*/,
    `TRACK_NUMBER` int(11) /*CHECK (TRACK_NUMBER > 0)*/,
    FOREIGN KEY (`PLAYLIST`) REFERENCES `PLAYLIST` (`PLAYLIST_NAME`),
    FOREIGN KEY (`CD_NUMBER`, `TRACK_NUMBER`) REFERENCES `SONG` (`SONG_CD_NUMBER`, `SONG_TRACK_NUMBER`),
    PRIMARY KEY (`PLAYLIST`, `CD_NUMBER`, `TRACK_NUMBER`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ------------------
-- table structure for USER
-- ------------------
CREATE TABLE `users` (
  `Login` varchar(20) NOT NULL,
  `Pass` varchar(20) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = latin1;

INSERT INTO `users` (`Login`, `Pass`)
VALUES ('Pierre', 'incorrect'),
  ('Sam', 'motdepasse');

LOAD DATA INFILE '/docker-entrypoint-initdb.d/users.csv' INTO TABLE `users` FIELDS TERMINATED BY ',' ENCLOSED BY '"' IGNORE 1 ROWS;