<!DOCTYPE html>
<html>

<head>
    <title>Tableau d'événements</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: lightgray;
        }
    </style>
</head>

<body>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=groupXX','groupXX', 'secret');
    $req = $bdd->query("SELECT 
    subquery1.SONG_CD_NUMBER, 
    subquery1.TOTAL_DURATION, 
    subquery1.MIN_DURATION, 
    subquery1.MAX_DURATION, 
    subquery1.AVG_DURATION, 
    subquery2.COUNT_IN_PLAYLIST, 
    subquery3.SONG_GENRES
FROM 
    (SELECT
        SONG_CD_NUMBER,
        SEC_TO_TIME(SUM(TIME_TO_SEC(SONG_DURATION))) AS TOTAL_DURATION,
        MIN(SONG_DURATION) AS MIN_DURATION,
        MAX(SONG_DURATION) AS MAX_DURATION,
        TIME_FORMAT(SEC_TO_TIME(ROUND(AVG(TIME_TO_SEC(SONG_DURATION)))),'%H:%i:%s') AS AVG_DURATION
    FROM 
        SONG
    GROUP BY
        SONG_CD_NUMBER) AS subquery1
    JOIN 
        (SELECT 
            SONG_CD_NUMBER, 
            COUNT(*) AS COUNT_IN_PLAYLIST
        FROM 
            SONG
        JOIN 
            CONTAINS C ON SONG_TRACK_NUMBER = C.TRACK_NUMBER AND SONG_CD_NUMBER = C.CD_NUMBER
        GROUP BY 
            SONG_CD_NUMBER
        ORDER BY 
            SONG_CD_NUMBER) AS subquery2 
    ON subquery1.SONG_CD_NUMBER = subquery2.SONG_CD_NUMBER 
    JOIN 
        (SELECT 
            SONG_CD_NUMBER, 
            GROUP_CONCAT(DISTINCT CASE 
                            WHEN SONG_GENRE = SPECIALIZES_NAME_SUBGENRE 
                            THEN CONCAT(SONG_GENRE, ' (', SPECIALIZES_NAME_GENRE, ')') 
                            ELSE SONG_GENRE 
                            END) AS SONG_GENRES
        FROM 
            SONG
        JOIN 
            GENRE ON SONG_GENRE = NAME_GENRE
        LEFT JOIN 
            SPECIALIZES ON SONG_GENRE = SPECIALIZES_NAME_SUBGENRE
        GROUP BY 
            SONG_CD_NUMBER) AS subquery3 
    ON subquery1.SONG_CD_NUMBER = subquery3.SONG_CD_NUMBER");

    echo "<table>";
    echo "<tr><th>Numéro de CD</th><th>Durée totale</th><th>Durée min</th><th>Durée max</th><th>Durée moyenne</th><th>Playlist</th><th>Genres</th></tr>";
    while ($tuple = $req->fetch()) {
        echo "<tr><td>" . $tuple['SONG_CD_NUMBER'] . "</td><td>" . $tuple['TOTAL_DURATION'] . "</td><td>" . $tuple['MIN_DURATION'] . "</td>
        <td>" . $tuple['MAX_DURATION'] . "</td><td>" . $tuple['AVG_DURATION'] . "</td><td>" . $tuple['COUNT_IN_PLAYLIST'] . "</td>
        <td>" . $tuple['SONG_GENRES'] . "</td></tr>";
    }
    echo "</table>";
    ?>

    </br>
    </br>
    <form method="post" action="../wendy.php">
        <input type="submit" value="RETOUR">
    </form>
</body>

</html>
