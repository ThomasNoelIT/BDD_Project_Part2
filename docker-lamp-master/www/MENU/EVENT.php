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

<h1>Events Table</h1>

<head>
    <title>Events Table</title>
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
</head>

<body>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');
    $bdd->beginTransaction();
    $req = $bdd->query("SELECT EVENT_NAME, EVENT_DATE, EVENT_RENTAL_FEES FROM EVENT ORDER BY EVENT_DATE, EVENT_NAME ASC LOCK IN SHARE MODE");
    $bdd->commit();

    echo "<table>";
    echo "<tr><th>Event Name</th><th>Price in Euro</th><th>Status</th></tr>";

    // Today's date
    $today = date("Y-m-d");
    while ($tuple = $req->fetch()) {
        // Get the event date
        $EVENT_date = $tuple['EVENT_DATE'];
        $tuple['EVENT_PRICE'] = $tuple['EVENT_RENTAL_FEES'] + 1500;
        if ($tuple['EVENT_PRICE'] < 1500) {
            $tuple['EVENT_PRICE'] = 1500;
        }
        if ($EVENT_date < $today) {
            $tuple['EVENT_STATUS'] = "PAST";
        } elseif ($EVENT_date > $today) {
            $tuple['EVENT_STATUS'] = "FUTURE";
        } else {
            $tuple['EVENT_STATUS'] = "TODAY";
        }
        echo "<tr><td>" . $tuple['EVENT_NAME'] . "</td><td>" . $tuple['EVENT_PRICE'] . "</td><td>" . $tuple['EVENT_STATUS'] . "</td></tr>";
    }
    echo "</table>";
    ?>
    </br>
    </br>
    <form method="post" action="../wendy.php">
        <input type="submit" value="BACK">
    </form>
</body>

</html>