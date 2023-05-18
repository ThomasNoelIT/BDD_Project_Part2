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
    <title>SONG UPDATE</title>
</head>

<body>
    <h1>SONG UPDATE</h1>
    <?php



    // Connexion à la base de données
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'chathub');
    $_POST['CD_NUMBER'] = $_SESSION['CD_NUMBER'];


    $req2 = $bdd->query("SELECT * FROM SONG WHERE SONG_CD_NUMBER = " . $_SESSION['CD_NUMBER']);

    try {
        $bdd->beginTransaction();
        $stmt = $bdd->prepare("SELECT SONG_TITLE, SONG_DURATION, SONG_ARTIST, SONG_GENRE FROM SONG WHERE SONG_CD_NUMBER = :CD_NUMBER LOCK IN SHARE MODE");
        $stmt->execute(array(':CD_NUMBER' => $_POST['CD_NUMBER']));
        $bdd->commit();
        $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur lors de la récupération des chansons : " . $e->getMessage();
        exit();
    }
    echo "<head>";
    echo "<title>Table of Songs</title>";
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

    echo "<h2>Table of Songs for the CD " . $_POST['CD_NUMBER'] . "</h2>";

    echo "<table>";
    echo "<tr><th>SONG TITLE</th><th>SONG DURATION</th><th>SONG ARTIST</th><th>SONG GENRE</th></tr>";

    while ($song = array_shift($songs)) {
        echo "<tr>";
        echo "<td>" . $song['SONG_TITLE'] . "</td>";
        echo "<td>" . $song['SONG_DURATION'] . "</td>";
        echo "<td>" . $song['SONG_ARTIST'] . "</td>";
        echo "<td>" . $song['SONG_GENRE'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";



    // Récupération des chansons du CD choisi
    if (isset($_POST['liste']) && ($_POST['liste'] == 1)) {
        $_SESSION['liste'] = $_POST['liste'];
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT SONG_TITLE, SONG_DURATION, SONG_ARTIST, SONG_GENRE FROM SONG WHERE SONG_CD_NUMBER = :CD_NUMBER LOCK IN SHARE MODE");
            $stmt->execute(array(':CD_NUMBER' => $_POST['CD_NUMBER']));
            $bdd->commit();
            $tracks = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des chansons : " . $e->getMessage();
            exit();
        }

        // Affichage de la liste déroulante
        echo "<h2>Which song do you want to update ?</h2>";
        // Modification d'une chanson
        ?>
        <form method="post" action="UPDATE_SONG.php">
            <select name="SONG_TRACK_NUMBER">
                <option value="0">Choose a song</option>
                <?php
                foreach ($tracks as $track) {
                    echo "<option value='" . $track['SONG_TRACK_NUMBER'] . "'>" . $track['SONG_TITLE'] . "</option>";
                }
                ?>
            </select>
            <input type='text' name='SONG_TITLE' placeholder='Title'>
            <input type='time' name='SONG_DURATION' placeholder='Duration' step="1">
            <input type='text' name='SONG_ARTIST' placeholder='Artist'>
            <input type='text' name='SONG_GENRE' placeholder='Genre'>

            <input type='submit' value='Submit'>
        </form>
        <?php
    }
    // Adding a song
    else if (isset($_POST['liste']) && ($_POST['liste'] == 2)) {
        $_SESSION['liste'] = $_POST['liste'];
        ?>
            <form method="post" action="UPDATE_SONG.php">
                <input type='text' name='SONG_TITLE' placeholder='Title'>
                <input type='text' name='SONG_GENRE' placeholder='Genre'>
                <input type='text' name='SONG_ARTIST' placeholder='Artist'>
                <input type='time' name='SONG_DURATION' placeholder='Duration' step="1">

                <input type='submit' value='Submit'>
            </form>
        <?php
    }

    // Deleting a song
    else if (isset($_POST['liste']) && ($_POST['liste'] == 3)) {
        $_SESSION['liste'] = $_POST['liste'];
        try {
            $stmt = $bdd->prepare("SELECT SONG_TRACK_NUMBER, SONG_TITLE FROM SONG WHERE SONG_CD_NUMBER = :CD_NUMBER");
            $stmt->execute(array(':CD_NUMBER' => $_SESSION['CD_NUMBER']));
            $tracks = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error retrieving songs: " . $e->getMessage();
            exit();
        }
        ?>
                <form method="post" action="UPDATE_SONG.php">
                    <select name="SONG_TRACK_NUMBER">
                        <option value="0">Choose a song</option>
                    <?php
                    foreach ($tracks as $track) {
                        echo "<option value='" . $track['SONG_TRACK_NUMBER'] . "'>" . $track['SONG_TITLE'] . "</option>";
                    }
                    ?>
                    </select>
                    <input type='submit' value='Delete'>
                </form>
        <?php
    }

    // Deleting the song from the database
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_TRACK_NUMBER'] != 0) && ($_SESSION['liste'] == 3)) {
        try {
            // Deleting the song from playlists
            $stmt = $bdd->prepare("DELETE FROM CONTAINS WHERE CONTAINS_TRACK_NUMBER = :SONG_TRACK_NUMBER AND CONTAINS_CD_NUMBER = :CD_NUMBER");
            $stmt->execute(array(':SONG_TRACK_NUMBER' => $_POST['SONG_TRACK_NUMBER'], ':CD_NUMBER' => $_SESSION['CD_NUMBER']));
            // Deleting the song from the database
            $stmt = $bdd->prepare("DELETE FROM SONG WHERE SONG_TRACK_NUMBER = :SONG_TRACK_NUMBER AND SONG_CD_NUMBER = :CD_NUMBER");
            $stmt->execute(array(':SONG_TRACK_NUMBER' => $_POST['SONG_TRACK_NUMBER'], ':CD_NUMBER' => $_SESSION['CD_NUMBER']));

            echo "Song successfully deleted! PAGE WILL RELOAD IN 3 SECONDS!";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_SONG.php">';

        } catch (PDOException $e) {
            echo "Error deleting song: " . $e->getMessage();
            exit();
        }
    }


    // Adding a song
    if (
        isset($_POST['SONG_TITLE']) && ($_POST['SONG_TITLE'] != "")
        && isset($_POST['SONG_GENRE']) && ($_POST['SONG_GENRE'] != "")
        && isset($_POST['SONG_DURATION']) && ($_POST['SONG_DURATION'] != "") && isset($_POST['SONG_ARTIST']) && ($_POST['SONG_ARTIST'] != "") && ($_SESSION['liste'] == 2)
    ) {
        try {
            // Calculating the track number of the new song
            $SONG_TRACK_NUMBER = count($songs) + 1;

            // Converting the duration format to minutes
            $SONG_DURATION = $_POST['SONG_DURATION'];
            if (!preg_match('/^\d{1,2}:\d{2}:\d{2}$/', $_POST['SONG_DURATION'])) {
                throw new Exception('The song duration must be in the format hh:mm:ss');
            }

            // Inserting the new song into the database
    
            $req = $bdd->prepare("INSERT INTO SONG (SONG_TRACK_NUMBER, SONG_TITLE, SONG_ARTIST, SONG_GENRE, SONG_CD_NUMBER, SONG_DURATION) 
                               VALUES (?, ?, ?, ?, ?, ?)");
            $req->execute([$SONG_TRACK_NUMBER, $_POST['SONG_TITLE'], $_POST['SONG_ARTIST'], $_POST['SONG_GENRE'], $_SESSION['CD_NUMBER'], $SONG_DURATION]);

            echo "The song has been added";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_SONG.php">';
        } catch (Exception $e) {
            echo "An error occurred: " . $e->getMessage();
        }
    } elseif (isset($_POST['SONG_TITLE']) && ($_POST['SONG_TITLE'] == "" && ($_SESSION['liste'] == 2))) {
        echo "Please fill in all the fields";
    }


    // Modifying the title
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_TITLE'] != "" && ($_SESSION['liste'] == 1))) {
        $bdd->beginTransaction();
        $req = $bdd->prepare("UPDATE SONG SET SONG_TITLE = ? WHERE SONG_TRACK_NUMBER = ? AND SONG_CD_NUMBER = ?");
        $req->execute([$_POST['SONG_TITLE'], $_POST['SONG_TRACK_NUMBER'], $_SESSION['CD_NUMBER']]);
        $bdd->commit();
        echo "The title modification has been made";

        ?>
        <br>
        <?php
    }
    // Modifying the duration
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_DURATION'] != "" && ($_SESSION['liste'] == 1))) {
        $bdd->beginTransaction();
        $req = $bdd->prepare("UPDATE SONG SET SONG_DURATION = ? WHERE SONG_TRACK_NUMBER = ? AND SONG_CD_NUMBER = ?");
        $req->execute([$_POST['SONG_DURATION'], $_POST['SONG_TRACK_NUMBER'], $_SESSION['CD_NUMBER']]);
        $bdd->commit();
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_SONG.php">';
        echo "The duration modification has been made";
        ?>
        <br>
        <?php
    }

    // Modifying the artist
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_ARTIST'] != "" && ($_SESSION['liste'] == 1))) {
        $bdd->beginTransaction();
        $req = $bdd->prepare("UPDATE SONG SET SONG_ARTIST = ? WHERE SONG_TRACK_NUMBER = ? AND SONG_CD_NUMBER = ?");
        $req->execute([$_POST['SONG_ARTIST'], $_POST['SONG_TRACK_NUMBER'], $_SESSION['CD_NUMBER']]);
        $bdd->commit();
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_SONG.php">';

        echo "The artist modification has been made";
        ?>
        <br>
        <?php
    }

    // Modifying the genre
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_GENRE'] != "" && ($_SESSION['liste'] == 1))) {
        $bdd->beginTransaction();
        $req = $bdd->prepare("UPDATE SONG SET SONG_GENRE = ? WHERE SONG_TRACK_NUMBER = ? AND SONG_CD_NUMBER = ?");
        $req->execute([$_POST['SONG_GENRE'], $_POST['SONG_TRACK_NUMBER'], $_SESSION['CD_NUMBER']]);
        $bdd->commit();
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_SONG.php">';
        echo "The genre modification has been made";
    }


    ?>
    <br>
    <br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Back to menu">
    </form>
    <br>

    <form method="post" action='UPDATE_CD.php'>
        <input type="submit" value="Back to CDs menu">
    </form>