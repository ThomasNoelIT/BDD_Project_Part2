<!DOCTYPE html>
<html>

<head>
    <title>EVENTS DASHBOARD</title>
</head>

<body>
    <h1>LOCATION UPDATE</h1>
    <?php
    // Connexion à la base de données
    $bdd = new PDO('mysql:host=db;dbname=groupXX','groupXX', 'secret');

    // Requête pour récupérer les événements, triés par date et par nom
    $req = $bdd->query("SELECT * FROM `EVENT` ORDER BY EVENT_DATE DESC, EVENT_NAME ASC");

    // Parcourir les événements et afficher leurs informations dans le tableau de bord
    while ($event = $req->fetch()) {
        // Déterminer le statut de l'événement (PAST, TODAY, ou FUTURE)
        $date = date_create($event['EVENT_DATE']); // La fonction date_create() est une fonction PHP qui permet de créer un nouvel objet de type DateTime.
        $today = date_create();
        $diff = date_diff($today, $date); // Calculer la différence entre la date actuelle et le jour de l'évènement
        if ($diff->days < 0) {
            $status = "PAST";
        } elseif ($diff->days == 0) {
            $status = "TODAY";
        } else {
            $status = "FUTURE";
        }

        // Calculer le coût total de l'événement
        $total_cost = $event['EVENT_RENTAL_FEES'] + 1500; // a flat rate of 1500 EUR for organizing the event so + 1.5k

        // Afficher les informations de l'événement dans le tableau de bord
        echo "<div>";
        echo "<h3>" . $event['name'] . "</h3>";
        echo "<p>Date: " . $event['EVENT_DATE'] . "</p>";
        echo "<p>Status: " . $status . "</p>";
        echo "<p>Cost: " . $total_cost . " EUR</p>";
        echo "</div>";
    }

    // Fermer la connexion à la base de données
    $bdd = null;
    ?>
</body>

</html>