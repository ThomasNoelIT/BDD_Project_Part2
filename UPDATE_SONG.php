<?php
session_start();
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
    $bdd = new PDO('mysql:host=db;dbname=groupXX','groupXX', 'secret');
    $_POST['CD_NUMBER'] = $_SESSION['CD_NUMBER'];
    $req2 = $bdd->query("SELECT * FROM SONG WHERE SONG_CD_NUMBER = " . $_SESSION['CD_NUMBER']);
    try {
        $stmt = $bdd->prepare("SELECT SONG_TITLE, SONG_DURATION, SONG_ARTIST, SONG_GENRE FROM SONG WHERE SONG_CD_NUMBER = :CD_NUMBER");
        $stmt->execute(array(':CD_NUMBER' => $_POST['CD_NUMBER']));
        $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur lors de la récupération des chansons : " . $e->getMessage();
        exit();
    }
    ?>
    <!-- Affichage du tableau HTML avec des bordures -->
    <table style="border-collapse: collapse; width: 100%;">
        <tr style="border: 1px solid #ddd;">
            <th style="border: 1px solid #ddd; padding: 8px;">Titre</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Durée</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Artiste</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Genre</th>
        </tr>

        <?php
        foreach ($songs as $song) {
            echo "<tr style='border: 1px solid #ddd;'>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $song['SONG_TITLE'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $song['SONG_DURATION'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $song['SONG_ARTIST'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $song['SONG_GENRE'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <?php

    // Récupération des chansons du CD choisi
    if (isset($_POST['liste']) && ($_POST['liste'] == 1)) {
        try {
            $stmt = $bdd->prepare("SELECT SONG_TRACK_NUMBER, SONG_TITLE FROM SONG WHERE SONG_CD_NUMBER = :CD_NUMBER");
            $stmt->execute(array(':CD_NUMBER' => $_SESSION['CD_NUMBER']));
            $tracks = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des chansons : " . $e->getMessage();
            exit();
        }

        // Affichage de la liste déroulante
    
        // Modification d'une chanson
        ?>
        <form method="post" action="UPDATE_SONG.php">
            <select name="SONG_TRACK_NUMBER">
                <option value="0">Choisir une chanson</option>
                <?php
                foreach ($tracks as $track) {
                    echo "<option value='" . $track['SONG_TRACK_NUMBER'] . "'>" . $track['SONG_TITLE'] . "</option>";
                }
                ?>
            </select>
            <input type='text' name='SONG_TITLE' placeholder='Titre'>
            <input type='text' name='SONG_ARTIST' placeholder='Artiste'>
            <input type='text' name='SONG_GENRE' placeholder='Genre'>
            <input type='submit' value='Soumettre'>
        </form>
        <?php
    }
    //ajout d'une chanson
    else if (isset($_POST['liste']) && ($_POST['liste'] == 2)) {
        ?>
            <form method="post" action="UPDATE_SONG.php">
                <input type='text' name='SONG_TITLE' placeholder='Titre'>
                <input type='text' name='SONG_ARTIST' placeholder='Artiste'>
                <input type='text' name='SONG_GENRE' placeholder='Genre'>
                <input type='text' name='SONG_DURATION' placeholder='Durée (mm:ss)'>
                <input type='submit' value='Soumettre'>
            </form>
        <?php
    }
    //suppression d'une chanson
    else if (isset($_POST['liste']) && ($_POST['liste'] == 3)) {
        $_SESSION['liste'] = $_POST['liste'];
        try {
            $stmt = $bdd->prepare("SELECT SONG_TRACK_NUMBER, SONG_TITLE FROM SONG WHERE SONG_CD_NUMBER = :CD_NUMBER");
            $stmt->execute(array(':CD_NUMBER' => $_SESSION['CD_NUMBER']));
            $tracks = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des chansons : " . $e->getMessage();
            exit();
        }
        ?>
                <form method="post" action="UPDATE_SONG.php">
                    <select name="SONG_TRACK_NUMBER">
                        <option value="0">Choisir une chanson</option>
                    <?php
                    foreach ($tracks as $track) {
                        echo "<option value='" . $track['SONG_TRACK_NUMBER'] . "'>" . $track['SONG_TITLE'] . "</option>";
                    }
                    ?>
                    </select>
                    <input type='submit' value='Supprimer'>
                </form>
        <?php
    }

    //Suppression de la chanson dans la base de données
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_TRACK_NUMBER'] != 0) && ($_SESSION['liste'] == 3)) {
        try {
            //Suppression de la chanson dans les playlists
            $stmt = $bdd->prepare("DELETE FROM PLAYLIST WHERE PLAYLIST_SONG_TRACK_NUMBER = :SONG_TRACK_NUMBER AND PLAYLIST_SONG_CD_NUMBER = :CD_NUMBER");
            $stmt = $bdd->prepare("DELETE FROM SONG WHERE SONG_TRACK_NUMBER = :SONG_TRACK_NUMBER AND SONG_CD_NUMBER = :CD_NUMBER");
            $stmt->execute(array(':SONG_TRACK_NUMBER' => $_POST['SONG_TRACK_NUMBER'], ':CD_NUMBER' => $_SESSION['CD_NUMBER']));
            echo "Chanson supprimée";
        } catch (PDOException $e) {
            echo "Erreur lors de la suppression de la chanson : " . $e->getMessage();
            exit();
        }
    }


    //Ajout d'une chanson
    if (
        isset($_POST['SONG_TITLE']) && ($_POST['SONG_TITLE'] != "")
        && isset($_POST['SONG_ARTIST']) && ($_POST['SONG_ARTIST'] != "")
        && isset($_POST['SONG_GENRE']) && ($_POST['SONG_GENRE'] != "")
        && isset($_POST['SONG_DURATION']) && ($_POST['SONG_DURATION'] != "")
    ) {
        try {
            while ($row = $req->fetch()) {
                $SONG_TRACK_NUMBER = $row['SONG_TRACK_NUMBER'];
            }
            $SONG_TRACK_NUMBER = $SONG_TRACK_NUMBER + 1;
            //transformer le format de la durée en minutes
            $SONG_DURATION = explode(":", $_POST['SONG_DURATION']);
            $SONG_DURATION = $SONG_DURATION[0] * 60 + $SONG_DURATION[1];

            $req = $bdd->query("INSERT INTO SONG (SONG_TRACK_NUMBER, SONG_TITLE, SONG_ARTIST, SONG_GENRE, SONG_CD_NUMBER , SONG_DURATION) 
                VALUES ('" . $SONG_TRACK_NUMBER . "' , '" . $_POST['SONG_TITLE'] . "', '" . $_POST['SONG_ARTIST'] . "', '"
                . $_POST['SONG_GENRE'] . "', " . $_SESSION['CD_NUMBER'] . ", " . $SONG_DURATION . ")");
            echo "L'ajout de la chanson a été effectué";
        } catch (PDOException $e) {
            echo "Veuillez remplir tous les champs";
        }
    }


    // Modification du titre
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_TITLE'] != "")) {
        $req = $bdd->query("UPDATE SONG SET SONG_TITLE = '" . $_POST['SONG_TITLE'] . "' WHERE SONG_TRACK_NUMBER = "
            . $_POST['SONG_TRACK_NUMBER'] . " AND SONG_CD_NUMBER = " . $_SESSION['CD_NUMBER']);
        echo "La modification du titre a été effectuée";
        ?>
        <br>
        <?php
    }
    // Modification de l'artiste
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_ARTIST'] != "")) {
        $req = $bdd->query("UPDATE SONG SET SONG_ARTIST = '" . $_POST['SONG_ARTIST'] . "' WHERE SONG_TRACK_NUMBER = "
            . $_POST['SONG_TRACK_NUMBER'] . " AND SONG_CD_NUMBER = " . $_SESSION['CD_NUMBER']);
        echo "La modification de l'artiste a été effectuée";
    }

    // Modification du genre
    if (isset($_POST['SONG_TRACK_NUMBER']) && ($_POST['SONG_GENRE'] != "")) {
        $req = $bdd->query("UPDATE SONG SET SONG_GENRE = '" . $_POST['SONG_GENRE'] . "' WHERE SONG_TRACK_NUMBER = "
            . $_POST['SONG_TRACK_NUMBER'] . " AND SONG_CD_NUMBER = " . $_SESSION['CD_NUMBER']);
        echo "La modification du genre a été effectuée";
    }


    ?>


    <br>
    <br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Retour au menu">
    </form>

    <form method="post" action='UPDATE_CD.php'>
        <input type="submit" value="Retour au menu des CDs">
    </form>