<?php
session_start();
if (!isset($_SESSION['login'])) {
    // Redirect the user to the login page or display an error message
    header('Location: ../wendy.php');
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>CD Information</title>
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
<h1>CD Information</h1>

<body>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');

    $order_by_attribute = isset($_POST['order_by_attribute']) ? $_POST['order_by_attribute'] : 'SONG_CD_NUMBER';
    $order_by_sort = isset($_POST['order_by_sort']) ? $_POST['order_by_sort'] : 'ASC';

    $bdd->beginTransaction();
    $req = $bdd->query("SELECT 
    subquery1.SONG_CD_NUMBER, 
    SEC_TO_TIME(SUM(TIME_TO_SEC(SONG_DURATION))) AS TOTAL_DURATION, 
    MIN(SONG_DURATION) AS MIN_DURATION, 
    MAX(SONG_DURATION) AS MAX_DURATION, 
    TIME_FORMAT(SEC_TO_TIME(ROUND(AVG(TIME_TO_SEC(SONG_DURATION)))),'%H:%i:%s') AS AVG_DURATION, 
    subquery2.COUNT_IN_PLAYLIST, 
    subquery3.SONG_GENRES
FROM 
    SONG
JOIN 
    (SELECT 
        SONG_CD_NUMBER, 
        SUM(TIME_TO_SEC(SONG_DURATION)) AS total_sec
    FROM 
        SONG
    GROUP BY 
        SONG_CD_NUMBER) AS subquery1 ON SONG.SONG_CD_NUMBER = subquery1.SONG_CD_NUMBER
JOIN 
    (SELECT 
        SONG_CD_NUMBER, 
        COUNT(*) AS COUNT_IN_PLAYLIST
    FROM 
        SONG
    JOIN 
        CONTAINS C ON SONG_TRACK_NUMBER = C.CONTAINS_TRACK_NUMBER AND SONG_CD_NUMBER = C.CONTAINS_CD_NUMBER
    GROUP BY 
        SONG_CD_NUMBER) AS subquery2 ON SONG.SONG_CD_NUMBER = subquery2.SONG_CD_NUMBER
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
        SONG_CD_NUMBER) AS subquery3 ON SONG.SONG_CD_NUMBER = subquery3.SONG_CD_NUMBER
GROUP BY 
    SONG.SONG_CD_NUMBER
ORDER BY $order_by_attribute $order_by_sort LOCK IN SHARE MODE");

    $bdd->commit();
    echo "<table>";
    echo "<tr><th>CD Number</th><th>Total Duration</th><th>Min Duration</th><th>Max Duration</th><th>Average Duration</th><th>Playlist</th><th>Genres</th></tr>";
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
        <input type="submit" value="BACK">
    </form>
</body>

</html>