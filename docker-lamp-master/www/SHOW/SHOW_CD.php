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
$query = "SELECT * FROM CD";

// Construction du tableau des critères de recherche
$criteria = array();

if (!empty($_POST['cdNumber'])) {
    $criteria[] = "CD_NUMBER = :cdNumber";
}

if (!empty($_POST['cdTitle'])) {
    $criteria[] = "TITLE LIKE CONCAT('%', :cdTitle, '%')";
}

if (!empty($_POST['cdProducer'])) {
    $criteria[] = "PRODUCER LIKE CONCAT('%', :cdProducer, '%')";
}

if (!empty($_POST['cdYear'])) {
    $criteria[] = "YEAR = :cdYear";
}

if (!empty($_POST['cdCopies'])) {
    $criteria[] = "COPIES = :cdCopies";
}

// Ajout des critères à la requête SQL
if (!empty($criteria)) {
    $query .= " WHERE " . implode(" AND ", $criteria);
}

// Préparation et exécution de la requête avec les paramètres
$result = $bdd->prepare($query);

if (!empty($_POST['cdNumber'])) {
    $result->bindParam(':cdNumber', $_POST['cdNumber']);
}

if (!empty($_POST['cdTitle'])) {
    $result->bindParam(':cdTitle', $_POST['cdTitle']);
}

if (!empty($_POST['cdProducer'])) {
    $result->bindParam(':cdProducer', $_POST['cdProducer']);
}

if (!empty($_POST['cdYear'])) {
    $result->bindParam(':cdYear', $_POST['cdYear']);
}

if (!empty($_POST['cdCopies'])) {
    $result->bindParam(':cdCopies', $_POST['cdCopies']);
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
    echo "<th>CD_NUMBER</th>";
    echo "<th>TITLE</th>";
    echo "<th>PRODUCER</th>";
    echo "<th>YEAR</th>";
    echo "<th>COPIES</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['CD_NUMBER'] . "</td>";
        echo "<td>" . $row['TITLE'] . "</td>";
        echo "<td>" . $row['PRODUCER'] . "</td>";
        echo "<td>" . $row['YEAR'] . "</td>";
        echo "<td>" . $row['COPIES'] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "No result in the table.";
}
?>
<br>

<form method="post" action="SHOW_CD.php">
    <label for="cdNumber">CD Number:</label>
    <input type="text" name="cdNumber" id="cdNumber">
    <br>
    <label for="cdTitle">CD Title:</label>
    <input type="text" name="cdTitle" id="cdTitle">
    <br>
    <label for="cdProducer">CD Producer:</label>
    <input type="text" name="cdProducer" id="cdProducer">
    <br>
    <label for="cdYear">CD Year:</label>
    <input type="text" name="cdYear" id="cdYear">
    <br>
    <label for="cdCopies">CD Copies:</label>
    <input type="text" name="cdCopies" id="cdCopies">
    <br>
    <input type="submit" value="Search">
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