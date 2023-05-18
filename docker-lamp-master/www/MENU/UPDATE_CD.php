<?php
session_start();
if (!isset($_SESSION['login'])) {
    // Rediriger l'utilisateur vers la page de connexion ou afficher un message d'erreur
    header('Location: ../wendy.php');
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>CD UPDATE</title>
</head>

<body>
    <h1>CD UPDATE</h1>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'chathub');
    //Récupération des CDs
    $bdd->beginTransaction();
    $req = $bdd->query("SELECT * FROM CD ORDER BY CD_NUMBER ASC LOCK IN SHARE MODE");
    $bdd->commit();
    //Affichage des CDs
    echo "<head>";
    echo "<title>Table of CDs</title>";
    echo "<style>";
    echo "table {";
    echo "    width: 100%;";
    echo "    border-collapse: collapse;";
    echo "}";
    echo "th, td {";
    echo "    border: 1px solid black;";
    echo "    padding: 8px;";
    echo "    text-align: left;";
    echo "}";
    echo "th {";
    echo "    background-color: lightgray;";
    echo "}";
    echo "</style>";
    echo "</head>";

    echo "<table>";
    echo "<h2>Table of CDs</h2>";
    echo "<tr><th style='background-color: lightgray'>CD NUMBER</th><th style='background-color: 
    lightgray'>TITLE</th><th style='background-color: lightgray'>YEAR</th></tr>";
    while ($tuple = $req->fetch()) {
        echo "<tr>";
        echo "<td>" . $tuple['CD_NUMBER'] . "</td>";
        echo "<td>" . $tuple['TITLE'] . "</td>";
        echo "<td>" . $tuple['YEAR'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    $bdd->beginTransaction();
    $req = $bdd->query("SELECT * FROM CD ORDER BY CD_NUMBER ASC LOCK IN SHARE MODE");
    $bdd->commit();
    ?>

    <label for="cd">Choose a CD :</label>
    <form method="post" action="UPDATE_CD.php">
        <select name="CD_NUMBER">
            <?php
            echo "<option value=0>None</option>";

            while ($tuple = $req->fetch()) {
                echo "<option value='" . $tuple['CD_NUMBER'] . "'>" . $tuple['TITLE'] . "</option>";
            }
            ?>
            </br>
        </select>
        <input type="submit" value="Submit">
    </form>
    <?php
    if (isset($_POST['CD_NUMBER']) && ($_POST['CD_NUMBER'] == 0)) {
        echo "<p>You have not chosen a CD. Please choose a valid CD</p>";
        echo "<p>The page will refresh in 3 seconds.</p>";
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_CD.php">';
    }
    // on récupère les données du CD choisi
    if (isset($_POST['CD_NUMBER']) && ($_POST['CD_NUMBER'] != 0)) {
        $_SESSION['CD_NUMBER'] = $_POST['CD_NUMBER'];

        // on affiche les chansons du CD choisi par un tableau    
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT SONG_TITLE, SONG_DURATION, SONG_ARTIST, SONG_GENRE FROM SONG WHERE SONG_CD_NUMBER = :CD_NUMBER ORDER BY SONG_TITLE ASC LOCK IN SHARE MODE");
            $stmt->execute(array(':CD_NUMBER' => $_POST['CD_NUMBER']));
            $bdd->commit();
            $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des chansons : " . $e->getMessage();
            exit();
        }

        echo "<head>";
        echo "<title>Table of CDs</title>";
        echo "<style>";
        echo "table {";
        echo "    width: 100%;";
        echo "    border-collapse: collapse;";
        echo "}";
        echo "th, td {";
        echo "    border: 1px solid black;";
        echo "    padding: 8px;";
        echo "    text-align: left;";
        echo "}";
        echo "th {";
        echo "    background-color: lightgray;";
        echo "}";
        echo "</style>";
        echo "</head>";

        echo "<table>";
        echo "<h2>Table of Songs for the CD " . $_POST['CD_NUMBER'] . "</h2>";

        echo "<tr><th style='background-color: lightgray'>SONG TITLE</th><th style='background-color:
        lightgray'>SONG DURATION</th><th style='background-color: lightgray'>SONG ARTIST</th><th style='background-color: lightgray'>SONG GENRE</th></tr>";
        while ($song = array_shift($songs)) {
            echo "<tr>";
            echo "<td>" . $song['SONG_TITLE'] . "</td>";
            echo "<td>" . $song['SONG_DURATION'] . "</td>";
            echo "<td>" . $song['SONG_ARTIST'] . "</td>";
            echo "<td>" . $song['SONG_GENRE'] . "</td>";
            echo "</tr>";
        }
        ?>
        </table>
        </br>
        </br>
        <p>What do you want to do with this CD ?</p>
        <form method="post" action="UPDATE_SONG.php">
            <select name="liste">
                <option value="0">Choose an action</option>
                <option value="1">Editing a song</option>
                <option value="2">Adding a song </option>
                <option value="3">Deleting a song</option>
            </select>
            <input type="submit" value="Sumbit">
        </form>
        </br>
        <?php
    }
    ?>

    </br>
    </br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Retour">
    </form>

</body>

</html>