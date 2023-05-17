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

<h1>Tableau des événements</h1>

<head>
    <title>Tableau d'événements</title>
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
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'chathub');

    $req = $bdd->query("SELECT EVENT_NAME, EVENT_DATE, EVENT_RENTAL_FEES FROM EVENT ORDER BY EVENT_DATE, EVENT_NAME ");

    echo "<table>";
    echo "<tr><th>Nom de l'événement</th><th>Prix en euro</th><th>Statut</th></tr>";

    // date d'aujourd'hui
    $today = date("Y-m-d");
    while ($tuple = $req->fetch()) {
        // on récupère la date de l'événement
        $EVENT_date = $tuple['EVENT_DATE'];
        $tuple['EVENT_PRICE'] = $tuple['EVENT_RENTAL_FEES'] + 1500;
        if ($tuple['EVENT_PRICE'] < 1500) {
            $tuple['EVENT_PRICE'] = 1500;
        }
        if ($EVENT_date < $today) {
            $tuple['EVENT_STATUS'] = "PASSE";
        } elseif ($EVENT_date > $today) {
            $tuple['EVENT_STATUS'] = "FUTUR";
        } else {
            $tuple['EVENT_STATUS'] = "AUJOURD'HUI";
        }
        echo "<tr><td>" . $tuple['EVENT_NAME'] . "</td><td>" . $tuple['EVENT_PRICE'] . "</td><td>" . $tuple['EVENT_STATUS'] . "</td></tr>";
    }
    echo "</table>";
    ?>
    </br>
    </br>
    <form method="post" action="../wendy.php">
        <input type="submit" value="RETOUR">
    </form>
</body>

</html>