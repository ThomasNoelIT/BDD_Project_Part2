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
    <title>Client Table</title>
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
    <h1>Client Table</h1>
    <?php

    try {
        $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');
    } catch (PDOException $e) {
        echo "Erreur de connexion à la base de données : " . $e->getMessage();
        exit();
    }

    // Requête SQL pour sélectionner tous les tuples de la table CLIENT
    $query = "SELECT * FROM CLIENT WHERE 1";

    // Variables pour les contraintes de recherche
    $lastName = isset($_POST['name']) ? $_POST['name'] : "";
    $firstName = isset($_POST['Fname']) ? $_POST['Fname'] : "";
    $email = isset($_POST['email']) ? $_POST['email'] : "";
    $phoneNumber = isset($_POST['phone']) ? $_POST['phone'] : "";

    // Ajout des contraintes de recherche à la requête SQL
    if (!empty($lastName)) {
        $query .= " AND LAST_NAME LIKE '%$lastName%'";
    }
    if (!empty($firstName)) {
        $query .= " AND FIRST_NAME LIKE '%$firstName%'";
    }
    if (!empty($email)) {
        $query .= " AND EMAIL_ADDRESS LIKE '%$email%'";
    }
    if (!empty($phoneNumber)) {
        $query .= " AND PHONE_NUMBER LIKE '%$phoneNumber%'";
    }

    // Exécuter la requête et récupérer les tuples
    $result = $bdd->prepare($query);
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
        echo "<th>CLIENT_NUMBER</th>";
        echo "<th>First name</th>";
        echo "<th>Last name</th>";
        echo "<th>Email Address</th>";
        echo "<th>Phone Number</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['CLIENT_NUMBER'] . "</td>";
            echo "<td>" . $row['FIRST_NAME'] . "</td>";
            echo "<td>" . $row['LAST_NAME'] . "</td>";
            echo "<td>" . $row['EMAIL_ADDRESS'] . "</td>";
            echo "<td>" . $row['PHONE_NUMBER'] . "</td>";
            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
    } else {
        echo "No result in the table.";
    }

    ?>

    <!-- Formulaire de recherche -->
    <h2>Search for a Client</h2>

    <form method="post">
        Last name: <input type="text" name="name"><br>
        <br>

        First name: <input type="text" name="Fname"><br>
        <br>

        Email: <input type="text" name="email"><br>
        <br>

        Phone Number: <input type="text" name="phone"><br>
        <br>

        <input type="submit" value="Rechercher">
    </form>

    <br>
    <form method="post" action='SHOW.php'>
        <input type="submit" value="BACK TO SHOW">
    </form>
    <br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="BACK TO MAIN MENU">
    </form>
    <br>