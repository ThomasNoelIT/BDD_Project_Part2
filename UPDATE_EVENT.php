<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>EVENT UPDATE</title>
</head>

<body>
    <h1>EVENT UPDATE</h1>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=groupXX','groupXX', 'secret');
    $req = $bdd->query("SELECT * FROM EVENT WHERE EVENT_DATE >= NOW()");
    ?>

    <label for="cd">Choisissez l'identifiant d'un événement :</label>
    <form method="post" action="UPDATE_EVENT.php">
        <select name="EVENT_ID">
            <?php
            echo "<option value=0>Choisir un identifiant</option>";

            while ($tuple = $req->fetch()) {
                echo "<option value='" . $tuple['EVENT_ID'] . "'>" . $tuple['EVENT_NAME'] . "</option>";
            }
            ?>
            </br>
        </select>
        <input type="submit" value="Soumettre">
    </form>
    <?php
    
    // on récupère les données de l'évènement choisi
    if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] != 0)) {
        $_SESSION['EVENT_ID'] = $_POST['EVENT_ID'];
        $req = $bdd->query("SELECT * FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
        $tuple = $req->fetch();
        // on affiche les chansons du CD choisi par un tableau
        //$req2 = $bdd->query("SELECT * FROM SONG WHERE SONG_CD_NUMBER = " . $_POST['CD_NUMBER']);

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
        </br>
        <form method="post" action="UPDATE_SONG.php">
            <select name="liste">
                <option value="0">Choisir une action</option>
                <option value="1">Modification d'une chanson</option>
                <option value="2">Ajout d'une chanson </option>
                <option value="3">Suppression d'une chanson</option>
            </select>
            <input type="submit" value="Soumettre">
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