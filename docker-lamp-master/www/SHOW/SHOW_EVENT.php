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
<h1>Event Table</h1>
<title>Event Table</title>

<?php

try {
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit();
}

// Requête SQL pour sélectionner tous les tuples de la table EVENT
$query = "SELECT * FROM EVENT WHERE 1";

// Variables pour les critères de recherche
$eventName = isset($_POST['eventName']) ? $_POST['eventName'] : "";
$eventDate = isset($_POST['eventDate']) ? $_POST['eventDate'] : "";
$eventDescription = isset($_POST['eventDescription']) ? $_POST['eventDescription'] : "";
$eventTheme = isset($_POST['eventTheme']) ? $_POST['eventTheme'] : "";
$eventClientID = isset($_POST['eventClientID']) ? $_POST['eventClientID'] : "";
$eventManagerID = isset($_POST['eventManagerID']) ? $_POST['eventManagerID'] : "";
$eventPlannerID = isset($_POST['eventPlannerID']) ? $_POST['eventPlannerID'] : "";
$eventDJID = isset($_POST['eventDJID']) ? $_POST['eventDJID'] : "";
$eventType = isset($_POST['eventType']) ? $_POST['eventType'] : "";
$eventLocationID = isset($_POST['eventLocationID']) ? $_POST['eventLocationID'] : "";
$eventRentalFees = isset($_POST['eventRentalFees']) ? $_POST['eventRentalFees'] : "";
$eventPlaylistName = isset($_POST['eventPlaylistName']) ? $_POST['eventPlaylistName'] : "";

// Ajout des critères de recherche à la requête SQL
if (!empty($eventName)) {
    $query .= " AND EVENT_NAME LIKE '%$eventName%'";
}
if (!empty($eventDate)) {
    $query .= " AND EVENT_DATE LIKE '%$eventDate%'";
}
if (!empty($eventDescription)) {
    $query .= " AND EVENT_DESCRIPTION LIKE '%$eventDescription%'";
}
if (!empty($eventTheme)) {
    $query .= " AND EVENT_THEME_NAME LIKE '%$eventTheme%'";
}
if (!empty($eventClientID)) {
    $query .= " AND EVENT_ID_CLIENT = '$eventClientID'";
}
if (!empty($eventManagerID)) {
    $query .= " AND EVENT_ID_MANAGER = '$eventManagerID'";
}
if (!empty($eventPlannerID)) {
    $query .= " AND EVENT_ID_PLANNER = '$eventPlannerID'";
}
if (!empty($eventDJID)) {
    $query .= " AND EVENT_ID_DJ = '$eventDJID'";
}
if (!empty($eventType)) {
    $query .= " AND EVENT_TYPE LIKE '%$eventType%'";
}
if (!empty($eventLocationID)) {
    $query .= " AND EVENT_ID_LOCATION = '$eventLocationID'";
}
if (!empty($eventRentalFees)) {
    $query .= " AND EVENT_RENTAL_FEES = '$eventRentalFees'";
}
if (!empty($eventPlaylistName)) {
    $query .= " AND EVENT_PLAYLIST_NAME LIKE '%$eventPlaylistName%'";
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
    echo "<th>EVENT_ID</th>";
    echo "<th>EVENT_NAME</th>";
    echo "<th>EVENT_DATE</th>";
    echo "<th>EVENT_DESCRIPTION</th>";
    echo "<th>EVENT_ID_CLIENT</th>";
    echo "<th>EVENT_ID_MANAGER</th>";
    echo "<th>EVENT_ID_PLANNER</th>";
    echo "<th>EVENT_ID_DJ</th>";
    echo "<th>EVENT_THEME_NAME</th>";
    echo "<th>EVENT_TYPE</th>";
    echo "<th>EVENT_ID_LOCATION</th>";
    echo "<th>EVENT_RENTAL_FEES</th>";
    echo "<th>EVENT_PLAYLIST_NAME</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['EVENT_ID'] . "</td>";
        echo "<td>" . $row['EVENT_NAME'] . "</td>";
        echo "<td>" . $row['EVENT_DATE'] . "</td>";
        echo "<td>" . $row['EVENT_DESCRIPTION'] . "</td>";
        echo "<td>" . $row['EVENT_ID_CLIENT'] . "</td>";
        echo "<td>" . $row['EVENT_ID_MANAGER'] . "</td>";
        echo "<td>" . $row['EVENT_ID_PLANNER'] . "</td>";
        echo "<td>" . $row['EVENT_ID_DJ'] . "</td>";
        echo "<td>" . $row['EVENT_THEME_NAME'] . "</td>";
        echo "<td>" . $row['EVENT_TYPE'] . "</td>";
        echo "<td>" . $row['EVENT_ID_LOCATION'] . "</td>";
        echo "<td>" . $row['EVENT_RENTAL_FEES'] . "</td>";
        echo "<td>" . $row['EVENT_PLAYLIST_NAME'] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";
} else {
    echo "No result in the table.";
}
?>
<br>
<h2>Search for an event</h2>

<form method="post" action="SHOW_EVENT.php">
    <label for="eventName">Event Name:</label>
    <input type="text" name="eventName" id="eventName">
    <br>
    <label for="eventDate">Event Date:</label>
    <input type="text" name="eventDate" id="eventDate">
    <br>
    <label for="eventDescription">Event Description:</label>
    <input type="text" name="eventDescription" id="eventDescription">
    <br>
    <label for="eventTheme">Event Theme:</label>
    <input type="text" name="eventTheme" id="eventTheme">
    <br>
    <label for="eventClientID">Event Client ID:</label>
    <input type="text" name="eventClientID" id="eventClientID">
    <br>
    <label for="eventManagerID">Event Manager ID:</label>
    <input type="text" name="eventManagerID" id="eventManagerID">
    <br>
    <label for="eventPlannerID">Event Planner ID:</label>
    <input type="text" name="eventPlannerID" id="eventPlannerID">
    <br>
    <label for="eventDJID">Event DJ ID:</label>
    <input type="text" name="eventDJID" id="eventDJID">
    <br>
    <label for="eventType">Event Type:</label>
    <input type="text" name="eventType" id="eventType">
    <br>
    <label for="eventLocationID">Event Location ID:</label>
    <input type="text" name="eventLocationID" id="eventLocationID">
    <br>
    <label for="eventRentalFees">Event Rental Fees:</label>
    <input type="text" name="eventRentalFees" id="eventRentalFees">
    <br>
    <label for="eventPlaylistName">Event Playlist Name:</label>
    <input type="text" name="eventPlaylistName" id="eventPlaylistName">
    <br>
    <input type="submit" value="Search">
</form>
<br>
<br>

<form method="post" action='SHOW.php'>
    <input type="submit" value="BACK TO SHOW">
</form>
<br>

<form method="post" action='../wendy.php'>
    <input type="submit" value="BACK TO MAIN MENU">
</form>
<br>