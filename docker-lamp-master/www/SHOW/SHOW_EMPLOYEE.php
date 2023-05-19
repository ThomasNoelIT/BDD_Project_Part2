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
$query = "SELECT * FROM EMPLOYEE";

// Construction du tableau des critères de recherche
$criteria = array();

if (!empty($_POST['empId'])) {
    $criteria[] = "EMP_ID = :empId";
}

if (!empty($_POST['empFirstName'])) {
    $criteria[] = "FIRST_NAME LIKE CONCAT('%', :empFirstName, '%')";
}

if (!empty($_POST['empLastName'])) {
    $criteria[] = "LAST_NAME LIKE CONCAT('%', :empLastName, '%')";
}

// Ajout des critères à la requête SQL
if (!empty($criteria)) {
    $query .= " WHERE " . implode(" AND ", $criteria);
}

// Préparation et exécution de la requête avec les paramètres
$result = $bdd->prepare($query);

if (!empty($_POST['empId'])) {
    $result->bindParam(':empId', $_POST['empId']);
}

if (!empty($_POST['empFirstName'])) {
    $result->bindParam(':empFirstName', $_POST['empFirstName']);
}

if (!empty($_POST['empLastName'])) {
    $result->bindParam(':empLastName', $_POST['empLastName']);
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
    echo "<th>EMP_ID</th>";
    echo "<th>FIRST_NAME</th>";
    echo "<th>LAST_NAME</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['EMP_ID'] . "</td>";
        echo "<td>" . $row['FIRST_NAME'] . "</td>";
        echo "<td>" . $row['LAST_NAME'] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "No result in the table.";
}
?>
<br>


<form method="post" action="SHOW_EMPLOYEE.php">
    <label for="empId">Employee ID:</label>
    <input type="text" name="empId" id="empId">
    <br>
    <label for="empFirstName">First Name:</label>
    <input type="text" name="empFirstName" id="empFirstName">
    <br>
    <label for="empLastName">Last Name:</label>
    <input type="text" name="empLastName" id="empLastName">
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