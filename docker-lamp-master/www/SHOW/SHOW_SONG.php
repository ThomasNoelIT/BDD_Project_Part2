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
<?php

try {
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit();
}

// Construction de la requête SQL de base
$query = "SELECT * FROM SONG";

// Construction du tableau des critères de recherche
$criteria = array();

if (!empty($_POST['cdNumber'])) {
    $criteria[] = "SONG_CD_NUMBER = :cdNumber";
}

if (!empty($_POST['trackNumber'])) {
    $criteria[] = "SONG_TRACK_NUMBER = :trackNumber";
}

if (!empty($_POST['songTitle'])) {
    $criteria[] = "SONG_TITLE LIKE CONCAT('%', :songTitle, '%')";
}

if (!empty($_POST['songArtist'])) {
    $criteria[] = "SONG_ARTIST LIKE CONCAT('%', :songArtist, '%')";
}

if (!empty($_POST['songGenre'])) {
    $criteria[] = "SONG_GENRE LIKE CONCAT('%', :songGenre, '%')";
}

// Ajout des critères à la requête SQL
if (!empty($criteria)) {
    $query .= " WHERE " . implode(" AND ", $criteria);
}

// Tri des résultats par numéro de CD et numéro de piste
$query .= " ORDER BY SONG_CD_NUMBER ASC, SONG_TRACK_NUMBER ASC";

// Préparation et exécution de la requête avec les paramètres
$result = $bdd->prepare($query);

if (!empty($_POST['cdNumber'])) {
    $result->bindParam(':cdNumber', $_POST['cdNumber']);
}

if (!empty($_POST['trackNumber'])) {
    $result->bindParam(':trackNumber', $_POST['trackNumber']);
}

if (!empty($_POST['songTitle'])) {
    $result->bindParam(':songTitle', $_POST['songTitle']);
}

if (!empty($_POST['songArtist'])) {
    $result->bindParam(':songArtist', $_POST['songArtist']);
}

if (!empty($_POST['songGenre'])) {
    $result->bindParam(':songGenre', $_POST['songGenre']);
}

$result->execute();

// Afficher les tuples

if ($result->rowCount() > 0) {
    echo "<table>";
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
    echo "<thead>";
    echo "<tr>";
    echo "<th>SONG_CD_NUMBER</th>";
    echo "<th>SONG_TRACK_NUMBER</th>";
    echo "<th>SONG_TITLE</th>";
    echo "<th>SONG_ARTIST</th>";
    echo "<th>SONG_DURATION</th>";
    echo "<th>SONG_GENRE</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['SONG_CD_NUMBER'] . "</td>";
        echo "<td>" . $row['SONG_TRACK_NUMBER'] . "</td>";
        echo "<td>" . $row['SONG_TITLE'] . "</td>";
        echo "<td>" . $row['SONG_ARTIST'] . "</td>";
        echo "<td>" . $row['SONG_DURATION'] . "</td>";
        echo "<td>" . $row['SONG_GENRE'] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "No result in the table.";
}
?>
<form method="post" action="SHOW_SONG.php">
    <label for="cdNumber">CD Number</label>
    <input type="text" name="cdNumber" id="cdNumber">
    <br>
    <label for="trackNumber">Track Number</label>
    <input type="text" name="trackNumber" id="trackNumber">
    <br>
    <label for="songTitle">Song Title</label>
    <input type="text" name="songTitle" id="songTitle">
    <br>
    <label for="songArtist">Song Artist</label>
    <input type="text" name="songArtist" id="songArtist">
    <br>
    <label for="songGenre">Song Genre</label>
    <input type="text" name="songGenre" id="songGenre">
    <br>
    <input type="submit" value="SEARCH">
</form>


<br>
<form method="post" action="SHOW.php">
    <input type="submit" value="BACK TO SHOW">
</form>
<br>

<form method="post" action="../wendy.php">
    <input type="submit" value="BACK TO MAIN MENU">
</form>
<br>

</html>