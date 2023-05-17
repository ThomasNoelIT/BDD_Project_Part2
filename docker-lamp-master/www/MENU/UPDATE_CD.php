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
    $req = $bdd->query("SELECT * FROM CD");
    //Affichage des CDs
    echo "<table>";
    echo "<tr><th>Numéro du CD</th><th>Titre</th><th>Année</th>";
    while ($tuple = $req->fetch()) {
        echo "<tr><td>" . $tuple['CD_NUMBER'] . "</td><td>" . $tuple['TITLE'] . "</td><td>" . $tuple['YEAR'] . "</td></tr>";
    }
    echo "</table>";
    $req = $bdd->query("SELECT * FROM CD");
    ?>

    <label for="cd">Choisissez un CD :</label>
    <form method="post" action="UPDATE_CD.php">
        <select name="CD_NUMBER">
            <?php
            echo "<option value=0>Choisir un CD</option>";

            while ($tuple = $req->fetch()) {
                echo "<option value='" . $tuple['CD_NUMBER'] . "'>" . $tuple['TITLE'] . "</option>";
            }
            ?>
            </br>
        </select>
        <input type="submit" value="Soumettre">
    </form>
    <?php
    // on récupère les données du CD choisi
    if (isset($_POST['CD_NUMBER']) && ($_POST['CD_NUMBER'] != 0)) {
        $_SESSION['CD_NUMBER'] = $_POST['CD_NUMBER'];

        // on affiche les chansons du CD choisi par un tableau    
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