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
$query = "SELECT * FROM LOCATION";

// Construction du tableau des critères de recherche
$criteria = array();

if (!empty($_POST['locationId'])) {
    $criteria[] = "LOCATION_ID = :locationId";
}

if (!empty($_POST['locationStreet'])) {
    $criteria[] = "LOCATION_STREET LIKE CONCAT('%', :locationStreet, '%')";
}

if (!empty($_POST['locationCity'])) {
    $criteria[] = "LOCATION_CITY LIKE CONCAT('%', :locationCity, '%')";
}

if (!empty($_POST['locationZipcode'])) {
    $criteria[] = "LOCATION_ZIPCODE LIKE CONCAT('%', :locationZipcode, '%')";
}

if (!empty($_POST['locationCountry'])) {
    $criteria[] = "LOCATION_COUNTRY LIKE CONCAT('%', :locationCountry, '%')";
}

if (!empty($_POST['locationComment'])) {
    $criteria[] = "LOCATION_COMMENT LIKE CONCAT('%', :locationComment, '%')";
}

// Ajout des critères à la requête SQL
if (!empty($criteria)) {
    $query .= " WHERE " . implode(" AND ", $criteria);
}

// Préparation et exécution de la requête avec les paramètres
$result = $bdd->prepare($query);

if (!empty($_POST['locationId'])) {
    $result->bindParam(':locationId', $_POST['locationId']);
}

if (!empty($_POST['locationStreet'])) {
    $result->bindParam(':locationStreet', $_POST['locationStreet']);
}

if (!empty($_POST['locationCity'])) {
    $result->bindParam(':locationCity', $_POST['locationCity']);
}

if (!empty($_POST['locationZipcode'])) {
    $result->bindParam(':locationZipcode', $_POST['locationZipcode']);
}

if (!empty($_POST['locationCountry'])) {
    $result->bindParam(':locationCountry', $_POST['locationCountry']);
}

if (!empty($_POST['locationComment'])) {
    $result->bindParam(':locationComment', $_POST['locationComment']);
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
    echo "<th>LOCATION_ID</th>";
    echo "<th>LOCATION_STREET</th>";
    echo "<th>LOCATION_CITY</th>";
    echo "<th>LOCATION_ZIPCODE</th>";
    echo "<th>LOCATION_COUNTRY</th>";
    echo "<th>LOCATION_COMMENT</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['LOCATION_ID'] . "</td>";
        echo "<td>" . $row['LOCATION_STREET'] . "</td>";
        echo "<td>" . $row['LOCATION_CITY'] . "</td>";
        echo "<td>" . $row['LOCATION_ZIPCODE'] . "</td>";
        echo "<td>" . $row['LOCATION_COUNTRY'] . "</td>";
        echo "<td>" . $row['LOCATION_COMMENT'] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "No result in the table.";
}
?>
<br>
<form method="post" action="SHOW_LOCATION.php">
    <label for="locationId">Location ID:</label>
    <input type="text" name="locationId" id="locationId">
    <br>
    <label for="locationStreet">Location Street:</label>
    <input type="text" name="locationStreet" id="locationStreet">
    <br>
    <label for="locationCity">Location City:</label>
    <input type="text" name="locationCity" id="locationCity">
    <br>
    <label for="locationZipcode">Location Zipcode:</label>
    <input type="text" name="locationZipcode" id="locationZipcode">
    <br>
    <label for="locationCountry">Location Country:</label>
    <input type="text" name="locationCountry" id="locationCountry">
    <br>
    <label for="locationComment">Location Comment:</label>
    <input type="text" name="locationComment" id="locationComment">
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