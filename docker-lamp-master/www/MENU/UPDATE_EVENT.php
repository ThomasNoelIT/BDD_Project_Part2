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
    <title>EVENT UPDATE</title>
</head>

<body>
    <h1>EVENT UPDATE</h1>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'chathub');
    //Récupération des évènements
    try {
        $bdd->beginTransaction();
        $stmt = $bdd->prepare("SELECT EVENT_ID, EVENT_NAME, EVENT_DATE, EVENT_DESCRIPTION, EVENT_ID_CLIENT, EVENT_ID_MANAGER, EVENT_ID_PLANNER,
            EVENT_ID_DJ, EVENT_THEME_NAME, EVENT_TYPE, EVENT_ID_LOCATION, EVENT_RENTAL_FEES, EVENT_PLAYLIST_NAME FROM EVENT WHERE EVENT_DATE >= 
            NOW() ORDER BY EVENT_ID ASC LOCK IN SHARE MODE");
        $stmt->execute(array(':EVENT_ID' => $_POST['EVENT_ID']));
        $bdd->commit();
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error while retrieving events:" . $e->getMessage();
        exit();
    }
    ?>
    <!-- Affichage du tableau HTML avec des bordures -->
    <table style="border-collapse: collapse; width: 100%;">
        <tr style="border: 1px solid #ddd;">
            <th style="border: 1px solid #ddd; padding: 8px;">ID</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Name</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Date</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Description</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Client</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Manager</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Planner</th>
            <th style="border: 1px solid #ddd; padding: 8px;">DJ</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Theme</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Type</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Location</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Rental fees</th>
            <th style="border: 1px solid #ddd; padding: 8px;">Playlist</th>
        </tr>
        <?php
        foreach ($events as $event) {
            echo "<tr style='border: 1px solid #ddd;'>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_ID'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_NAME'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_DATE'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_DESCRIPTION'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_ID_CLIENT'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_ID_MANAGER'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_ID_PLANNER'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_ID_DJ'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_THEME_NAME'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_TYPE'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_ID_LOCATION'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_RENTAL_FEES'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $event['EVENT_PLAYLIST_NAME'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <br>
    <?php
    try {
        $bdd->beginTransaction();
        $stmt = $bdd->prepare("SELECT EVENT_ID FROM EVENT WHERE EVENT_DATE >= NOW() ORDER BY EVENT_ID ASC LOCK IN SHARE MODE");
        $stmt->execute(array(':EVENT_ID' => $_SESSION['EVENT_ID']));
        $bdd->commit();
        $tracks = $stmt->fetchAll();

    } catch (PDOException $e) {
        echo "Error retrieving identifiers of future events:" . $e->getMessage();
        exit();
    }
    ?>

    <label for="event">Choose the id of the event to modify:</label>
    <form method="post" action="UPDATE_EVENT.php">
        <select name="EVENT_ID">
            <option value="0">Choose an id</option>
            <?php
            foreach ($tracks as $track) {
                echo "<option value='" . $track['EVENT_ID'] . "'>" . $track['EVENT_ID'] . "</option>";
            }
            ?>
        </select>
        <input type='text' name='EVENT_NAME' placeholder='Name'>
        <input type='date' name='EVENT_DATE' placeholder='Date'>
        <input type='text' name='EVENT_DESCRIPTION' placeholder='Description'>

        <?php
        // =============================================================================================================
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT CLIENT_NUMBER FROM CLIENT ORDER BY CLIENT_NUMBER ASC LOCK IN SHARE MODE");
            $stmt->execute(array(':CLIENT_NUMBER' => $_SESSION['CLIENT_NUMBER']));
            $bdd->commit();
            $clients = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error while retrieving customer id:" . $e->getMessage();
            exit();
        }
        ?>
        <select name="CLIENT_NUMBER">
            <option value="0">Choose a client</option>
            <?php
            foreach ($clients as $client) {
                echo "<option value='" . $client['CLIENT_NUMBER'] . "'>" . $client['CLIENT_NUMBER'] . "</option>";
            }
            ?>
        </select>

        <?php
        // =============================================================================================================
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT MANAGER_ID FROM MANAGER ORDER BY MANAGER_ID ASC LOCK IN SHARE MODE");
            $stmt->execute(array(':MANAGER_ID' => $_SESSION['MANAGER_ID']));
            $bdd->commit();
            $managers = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error while retrieving manager id:" . $e->getMessage();
            exit();
        }
        ?>
        <select name="MANAGER_ID">
            <option value="0">Choose a manager</option>
            <?php
            foreach ($managers as $manager) {
                echo "<option value='" . $manager['MANAGER_ID'] . "'>" . $manager['MANAGER_ID'] . "</option>";
            }
            ?>
        </select>

        <?php
        // =============================================================================================================
        try {
            $stmt = $bdd->prepare("SELECT PLANNER_ID FROM PLANNER ORDER BY PLANNER_ID");
            $stmt->execute(array(':PLANNER_ID' => $_SESSION['PLANNER_ID']));
            $planeners = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error while retrieving planner id:" . $e->getMessage();
            exit();
        }
        ?>
        <select name="PLANNER_ID">
            <option value="0">Choose a planner</option>
            <?php
            foreach ($planeners as $planener) {
                echo "<option value='" . $planener['PLANNER_ID'] . "'>" . $planener['PLANNER_ID'] . "</option>";
            }
            ?>
        </select>

        <?php
        // =============================================================================================================
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT DJ_ID FROM DJ ORDER BY DJ_ID ASC LOCK IN SHARE MODE");
            $stmt->execute(array(':DJ_ID' => $_SESSION['DJ_ID']));
            $bdd->commit();
            $djs = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error while retrieving DJ id:" . $e->getMessage();
            exit();
        }
        ?>
        <select name="DJ_ID">
            <option value="0">Choose a DJ</option>
            <?php
            foreach ($djs as $dj) {
                echo "<option value='" . $dj['DJ_ID'] . "'>" . $dj['DJ_ID'] . "</option>";
            }
            ?>
        </select>

        <?php
        // =============================================================================================================
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT THEME_NAME FROM THEME ORDER BY THEME_NAME ASC LOCK IN SHARE MODE");
            $stmt->execute();
            $bdd->commit();
            $themes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error while retrieving themes:" . $e->getMessage();
            exit();
        }
        ?>
        <select name="THEME_NAME">
            <option value="">Choose a theme</option>
            <?php foreach ($themes as $theme): ?>
                <option value="<?php echo $theme['THEME_NAME']; ?>"><?php echo $theme['THEME_NAME']; ?></option>
            <?php endforeach; ?>
        </select>

        <input type='text' name='EVENT_TYPE' placeholder='Type'>

        <?php
        // =============================================================================================================
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT * FROM LOCATION ORDER BY LOCATION_ID ASC LOCK IN SHARE MODE");
            $stmt->execute();
            $bdd->commit();
            $locations = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error while retrieving locations:" . $e->getMessage();
            exit();
        }
        ?>
        <select name="LOCATION_ID">
            <option value="">Choose a location</option>
            <option value="0">No location</option>
            <?php
            foreach ($locations as $location) {
                echo "<option value='" . $location['LOCATION_ID'] . "'>" . $location['LOCATION_ID'] .
                    ' / ' . $location['LOCATION_STREET'] . ' / ' . $location['LOCATION_CITY'] .
                    ' / ' . $location['LOCATION_ZIPCODE'] . ' / ' . $location['LOCATION_COUNTRY'] .
                    ' / ' . $location['LOCATION_COMMENT'] . "</option>";
            }
            ?>
        </select>

        <input type='text' name='EVENT_RENTAL_FEES' placeholder='Rental fees'>

        <?php
        // =============================================================================================================
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT PLAYLIST_NAME FROM PLAYLIST ORDER BY PLAYLIST_NAME ASC LOCK IN SHARE MODE");
            $stmt->execute();
            $bdd->commit();
            $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error while retrieving playlists:" . $e->getMessage();
            exit();
        }
        ?>
        <select name="PLAYLIST_NAME">
            <option value="">Choose a playlist</option>
            <option value="1">No playlist</option>
            <?php foreach ($playlists as $playlist): ?>
                <option value="<?php echo $playlist['PLAYLIST_NAME']; ?>"><?php echo $playlist['PLAYLIST_NAME']; ?></option>
            <?php endforeach; ?>
        </select>


        <input type='submit' value='Soumettre'>
    </form>


    <?php
    // vérifier ID event futur ?
    
    // Modification du nom (random)
    if (isset($_POST['EVENT_NAME']) && ($_POST['EVENT_NAME'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an id before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_NAME = '" . $_POST['EVENT_NAME'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "The name change has been made.<br>";
            echo "Please wait for the page to update.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification de la date /!\ la nouvelle date doit être future + n'engendre aucun conflit horaire pour les employés
    // faute dans conflit horaire DJ et planner + pas manager + CD
    if (isset($_POST['EVENT_DATE']) && ($_POST['EVENT_DATE'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an id before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $event_date = strtotime($_POST['EVENT_DATE']);
            $current_time = time();
            if ($event_date < $current_time) {
                echo "Please select a future date.<br>";
                echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                exit(); // terminer le script pour éviter d'autres affichages indésirables
            } else { /*
if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == 0)) {
$req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_DATE = '" . $_POST['EVENT_DATE'] . "'");
$demande = $req->fetch(PDO::FETCH_ASSOC);
$req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
$actuel = $req->fetch(PDO::FETCH_ASSOC);
if ($demande['EVENT_ID_MANAGER'] == $actuel['EVENT_ID_MANAGER']) {
echo "Date : The selected date creates a time conflict for the current event manager.<br>";
echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
//exit(); // terminer le script pour éviter d'autres affichages indésirables
}
}*/

                // Checking for conflicts with the planner
                if (isset($_POST['PLANNER_ID']) && ($_POST['PLANNER_ID'] == 0)) {
                    $bdd->beginTransaction();
                    $req = $bdd->query("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_DATE = " . $_POST['EVENT_DATE'] . " FOR UPDATE");
                    $bdd->commit();
                    $demande = $req->fetch(PDO::FETCH_ASSOC);

                    $bdd->beginTransaction();
                    $req = $bdd->query("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID'] . " FOR UPDATE");
                    $bdd->commit();
                    $actuel = $req->fetch(PDO::FETCH_ASSOC);

                    if ($demande['EVENT_ID_PLANNER'] == $actuel['EVENT_ID_PLANNER']) {
                        echo "Date: The selected date causes a scheduling conflict for the current event planner.<br>";
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        //exit(); // Terminate the script to avoid further undesired output
                    }
                }

                if (isset($_POST['DJ_ID']) && ($_POST['DJ_ID'] == 0)) {
                    $bdd->beginTransaction();
                    $req = $bdd->query("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_DATE = " . $_POST['EVENT_DATE'] . " FOR UPDATE");
                    $bdd->commit();
                    $demande = $req->fetch(PDO::FETCH_ASSOC);

                    $bdd->beginTransaction();
                    $req = $bdd->query("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID'] . " FOR UPDATE");
                    $bdd->commit();
                    $actuel = $req->fetch(PDO::FETCH_ASSOC);

                    if ($demande['EVENT_ID_DJ'] == $actuel['EVENT_ID_DJ']) {
                        echo "Date: The selected date causes a scheduling conflict for the current DJ of the event.<br>";
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        //exit(); // Terminate the script to avoid further undesired output
                    }
                }

                $bdd->beginTransaction();
                $req = $bdd->query("UPDATE EVENT SET EVENT_DATE = '" . $_POST['EVENT_DATE'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID'] . " FOR UPDATE");
                $bdd->commit();
                echo "The date modification has been completed.<br>";
                echo "Please wait for the page to be updated.<br>";
                echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            }
        }
    }


    // Modification du description (random)
    if (isset($_POST['EVENT_DESCRIPTION']) && ($_POST['EVENT_DESCRIPTION'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an id before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_DESCRIPTION = '" . $_POST['EVENT_DESCRIPTION'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "La modification de la description a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du Client
    if (isset($_POST['CLIENT_NUMBER']) && ($_POST['CLIENT_NUMBER'] != "") && ($_POST['CLIENT_NUMBER'] != 0)) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an id before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_CLIENT = '" . $_POST['CLIENT_NUMBER'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "La modification du client a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification de la Manager /!\ un seul par jour + vérification supervision
    if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
        // vérification de la sélection de l'ID de l'event 
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an id before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            if (isset($_POST['PLANNER_ID']) && $_POST['PLANNER_ID'] == 0) {
                $managerId = $_POST['MANAGER_ID'];
                $eventId = $_POST['EVENT_ID'];

                // Requête SQL
                $query = "SELECT EVENT_ID_PLANNER
                          FROM EVENT
                          WHERE EVENT_ID = $eventId
                            AND EVENT_ID_PLANNER IN (
                              SELECT SUPERVISION_ID_EMPLOYEE
                              FROM SUPERVISION
                              WHERE SUPERVISION_ID_MANAGER = $managerId 
                              LOCK IN SHARE MODE
                            )";

                // Exécution de la requête
                $bdd->beginTransaction();
                $result = $bdd->query($query);
                $bdd->commit();

                // Vérification du résultat
                if ($result && $result->rowCount() > 0) {
                    // The planner is supervised by the new manager
                    $plannerId = $result->fetch(PDO::FETCH_ASSOC)['EVENT_ID_PLANNER'];
                    echo "The current planner (ID $plannerId) is supervised by the selected new manager.<br>";
                } else {
                    // The planner is not supervised by the new manager
                    echo "The current planner is not supervised by the selected new manager.<br>";
                    echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit();
                }
            }

            if (isset($_POST['DJ_ID']) && $_POST['DJ_ID'] == 0) {
                $managerId = $_POST['MANAGER_ID'];
                $eventId = $_POST['EVENT_ID'];

                // Requête SQL
                $query = "SELECT EVENT_ID_DJ
                          FROM EVENT
                          WHERE EVENT_ID = $eventId
                            AND EVENT_ID_DJ IN (
                              SELECT SUPERVISION_ID_EMPLOYEE
                              FROM SUPERVISION
                              WHERE SUPERVISION_ID_MANAGER = $managerId
                            )";

                // Exécution de la requête
                $result = $bdd->query($query);

                // Check the result
                if ($result && $result->rowCount() > 0) {
                    // The DJ is supervised by the new manager
                    $djId = $result->fetch(PDO::FETCH_ASSOC)['EVENT_ID_DJ'];
                    echo "The current DJ (ID $djId) is supervised by the selected new manager.<br>";
                } else {
                    // The DJ is not supervised by the new manager
                    echo "The current DJ is not supervised by the selected new manager.<br>";
                    echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit();
                }
            }

            // Check the manager's schedule
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $date = $req->fetch(PDO::FETCH_ASSOC);

            $req = $bdd->prepare("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $manager = $req->fetch(PDO::FETCH_ASSOC);

            if ($manager && $manager['EVENT_ID_MANAGER'] == $_POST['MANAGER_ID']) {
                echo "Manager: The selected manager is already assigned to another event on the same date.<br>";
                //exit();
            }
            // Update the new manager
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_MANAGER = '" . $_POST['MANAGER_ID'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "Manager: The manager modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Planner modification /!\ Only one per day + supervision verification
    if (isset($_POST['PLANNER_ID']) && ($_POST['PLANNER_ID'] != "") && ($_POST['PLANNER_ID'] != 0)) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an ID before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminate the script to avoid further undesired output
        } else {
            // Check supervision
            $req = $bdd->query("SELECT SUPERVISION_ID_MANAGER FROM SUPERVISION WHERE SUPERVISION_ID_EMPLOYEE = " . $_POST['PLANNER_ID']);
            $supervision = $req->fetch(PDO::FETCH_ASSOC);
            $req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            $manager = $req->fetch(PDO::FETCH_ASSOC);
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $_POST['MANAGER_ID']) {
                    echo "Planner: The manager you want to select does not supervise the selected planner.<br>";
                }
            }
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == "0")) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $manager['EVENT_ID_MANAGER']) {
                    echo "Planner: Nice try, but the selected planner is not supervised by the current manager.<br>";
                    echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit(); // Terminate the script to avoid further undesired output
                }
            }
            // Check planner's schedule
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $date = $req->fetch(PDO::FETCH_ASSOC);

            $req = $bdd->prepare("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $planner = $req->fetch(PDO::FETCH_ASSOC);

            if ($planner && $planner['EVENT_ID_PLANNER'] == $_POST['PLANNER_ID']) {
                echo "Planner: The selected planner is already assigned to another event on the same date.<br>";
                //exit();
            }
            // Update the new planner
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_PLANNER = '" . $_POST['PLANNER_ID'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "Planner: The planner modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }


    // DJ modification /!\ Only one per day + supervision verification
    if (isset($_POST['DJ_ID']) && ($_POST['DJ_ID'] != "") && ($_POST['DJ_ID'] != 0)) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an ID before any modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminate the script to avoid further undesired output
        } else {
            // Check supervision
            $req = $bdd->query("SELECT SUPERVISION_ID_MANAGER FROM SUPERVISION WHERE SUPERVISION_ID_EMPLOYEE = " . $_POST['DJ_ID']);
            $supervision = $req->fetch(PDO::FETCH_ASSOC);
            $req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            $manager = $req->fetch(PDO::FETCH_ASSOC);
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $_POST['MANAGER_ID']) {
                    echo "DJ: The manager you want to select does not supervise the selected DJ.<br>";
                }
            }
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == "0")) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $manager['EVENT_ID_MANAGER']) {
                    echo "DJ: Nice try, but the selected DJ is not supervised by the current manager.<br>";
                    echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit(); // Terminate the script to avoid further undesired output
                }
            }

            // Check DJ's schedule
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $date = $req->fetch(PDO::FETCH_ASSOC);

            $req = $bdd->prepare("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $dj = $req->fetch(PDO::FETCH_ASSOC);

            if ($dj && $dj['EVENT_ID_DJ'] == $_POST['DJ_ID']) {
                echo "DJ: The selected DJ is already booked for another event on the same date.<br>";
                //exit();
            }

            // Check specialization table: No
    
            // Update the new DJ
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_DJ = '" . $_POST['DJ_ID'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "DJ: The DJ modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }


    // Theme modification /!\ Check SUITABLEFOR table
    if (isset($_POST['THEME_NAME']) && ($_POST['THEME_NAME'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an ID before any modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminate the script to avoid further undesired output
        } else {
            // User also selects a new playlist at the same time
            if (isset($_POST['PLAYLIST_NAME']) && ($_POST['PLAYLIST_NAME'] != "") && ($_POST['PLAYLIST_NAME'] != 1)) { // if $_POST['PLAYLIST_NAME'] = 1, user selected "no playlist"
                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_PLAYLIST FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_THEME = ?");
                $req->execute(array($_POST['THEME_NAME']));
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if ($demande['SUITABLEFOR_NAME_PLAYLIST'] != $_POST['PLAYLIST_NAME']) {
                    echo "The selected playlist is not suitable for the selected theme.<br>";
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit();
                }
            } else {
                // User only selects a new theme
                $req = $bdd->prepare("SELECT EVENT_PLAYLIST_NAME FROM EVENT WHERE EVENT_ID = ?");
                $req->execute(array($_POST['EVENT_ID']));
                $actuel = $req->fetch(PDO::FETCH_ASSOC);

                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_PLAYLIST FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_THEME = ?");
                $req->execute(array($_POST['THEME_NAME']));
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if ($actuel['EVENT_PLAYLIST_NAME'] != "") { // if no playlist saved => no issue
                    if (strtolower($actuel['EVENT_PLAYLIST_NAME']) != strtolower($demande['SUITABLEFOR_NAME_PLAYLIST'])) { // convert to lowercase to avoid case sensitivity issues
                        echo "The selected theme is not suitable for the current event's playlist.<br>";
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        //exit();
                    }
                }
            }
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_THEME_NAME = ? WHERE EVENT_ID = ?");
            $req->execute(array($_POST['THEME_NAME'], $_POST['EVENT_ID']));

            echo "The theme modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Event type modification (random)
    if (isset($_POST['EVENT_TYPE']) && ($_POST['EVENT_TYPE'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an ID before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminate the script to avoid further undesired output
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_TYPE = '" . $_POST['EVENT_TYPE'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "The event type modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Location modification /!\ Optional attribute (possibility to delete existing value or leave as null)
// "No location" option has a value of 0
    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_ID'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an ID before any modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminate the script to avoid further undesired output
        } else {
            $locationId = $_POST['LOCATION_ID'];
            // Update the event's location
            $eventId = $_POST['EVENT_ID'];
            $stmt = $bdd->prepare("UPDATE EVENT SET EVENT_ID_LOCATION = :locationId WHERE EVENT_ID = :eventId");
            $stmt->bindParam(':locationId', $locationId);
            $stmt->bindParam(':eventId', $eventId);
            $stmt->execute();
            echo "The location modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }


    // Modification des frais de location /!\ attribut facultatif (possibilité de supprimer la valeur existante ou laisser une valeur nulle)
    if (isset($_POST['EVENT_RENTAL_FEES']) && ($_POST['EVENT_RENTAL_FEES'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an ID before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminate the script to avoid further undesired output
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_RENTAL_FEES = '" . $_POST['EVENT_RENTAL_FEES'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "The rental fees modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du Playlist /!\ vérification de la table SUITABLEFOR + attribut facultatif (possibilité de supprimer la playlist existante et laisser la case vide)
    if (isset($_POST['PLAYLIST_NAME']) && ($_POST['PLAYLIST_NAME'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Please select an ID before any modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminate the script to avoid further undesired output
        } else {
            // Supprimer la playlist et laisser la case vide
            $playlistName = $_POST['PLAYLIST_NAME'];
            if ($playlistName == 1) {
                $playlistName = "";
            } else {
                // Vérification de la table SUITABLEFOR uniquement si l'utilisateur n'a pas sélectionné "Aucune playlist"
                // Vérification si l'utilisateur modifie uniquement la playlist (la modification simultanée est testée dans la section thème)
                $req = $bdd->prepare("SELECT EVENT_THEME_NAME FROM EVENT WHERE EVENT_ID = ?");
                $req->execute(array($_POST['EVENT_ID']));
                $actuel = $req->fetch(PDO::FETCH_ASSOC);

                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_THEME FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_PLAYLIST = ?");
                $req->execute(array($_POST['PLAYLIST_NAME']));
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if (strtolower($actuel['EVENT_THEME_NAME']) != strtolower($demande['SUITABLEFOR_NAME_THEME'])) { // Convert to lowercase to avoid case sensitivity issues
                    echo "The selected playlist is not suitable for the current event's theme.<br>";
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit();
                }
            }

            // Update the event's playlist
            $eventId = $_POST['EVENT_ID'];
            $stmt = $bdd->prepare("UPDATE EVENT SET EVENT_PLAYLIST_NAME = :playlistName WHERE EVENT_ID = :eventId");
            $stmt->bindParam(':playlistName', $playlistName);
            $stmt->bindParam(':eventId', $eventId);
            $stmt->execute();
            echo "The playlist modification has been completed.<br>";
            echo "Please wait for the page to be updated.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    ?>
    </br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Back">
    </form>
</body>

</html>