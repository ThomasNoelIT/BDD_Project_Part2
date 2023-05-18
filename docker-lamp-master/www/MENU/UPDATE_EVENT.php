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
    $req = $bdd->query("SELECT * FROM EVENT WHERE EVENT_DATE >= NOW()");
    try {
        $stmt = $bdd->prepare("SELECT EVENT_ID, EVENT_NAME, EVENT_DATE, EVENT_DESCRIPTION, EVENT_ID_CLIENT, EVENT_ID_MANAGER, EVENT_ID_PLANNER,
            EVENT_ID_DJ, EVENT_THEME_NAME, EVENT_TYPE, EVENT_ID_LOCATION, EVENT_RENTAL_FEES, EVENT_PLAYLIST_NAME FROM EVENT WHERE EVENT_DATE >= NOW()");
        $stmt->execute(array(':EVENT_ID' => $_POST['EVENT_ID']));
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur lors de la récupération des évènements : " . $e->getMessage();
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
        $stmt = $bdd->prepare("SELECT EVENT_ID FROM EVENT WHERE EVENT_DATE >= NOW()");
        $stmt->execute(array(':EVENT_ID' => $_SESSION['EVENT_ID']));
        $tracks = $stmt->fetchAll();

    } catch (PDOException $e) {
        echo "Erreur lors de la récupération des identifiants des évènements futurs :" . $e->getMessage();
        exit();
    }
    ?>

    <label for="event">Choisissez l'identifiant de l'évènement à modifier :</label>
    <form method="post" action="UPDATE_EVENT.php">
        <select name="EVENT_ID">
            <option value="0">Choisir un identifiant</option>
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
            $stmt = $bdd->prepare("SELECT CLIENT_NUMBER FROM CLIENT ORDER BY CLIENT_NUMBER");
            $stmt->execute(array(':CLIENT_NUMBER' => $_SESSION['CLIENT_NUMBER']));
            $clients = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des identifiants des clients :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="CLIENT_NUMBER">
            <option value="0">Choisir un client</option>
            <?php
            foreach ($clients as $client) {
                echo "<option value='" . $client['CLIENT_NUMBER'] . "'>" . $client['CLIENT_NUMBER'] . "</option>";
            }
            ?>
        </select>

        <?php
        // =============================================================================================================
        try {
            $stmt = $bdd->prepare("SELECT MANAGER_ID FROM MANAGER ORDER BY MANAGER_ID");
            $stmt->execute(array(':MANAGER_ID' => $_SESSION['MANAGER_ID']));
            $managers = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des identifiants des managers :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="MANAGER_ID">
            <option value="0">Choisir un manager</option>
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
            echo "Erreur lors de la récupération des identifiants des planner :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="PLANNER_ID">
            <option value="0">Choisir un planner</option>
            <?php
            foreach ($planeners as $planener) {
                echo "<option value='" . $planener['PLANNER_ID'] . "'>" . $planener['PLANNER_ID'] . "</option>";
            }
            ?>
        </select>

        <?php
        // =============================================================================================================
        try {
            $stmt = $bdd->prepare("SELECT DJ_ID FROM DJ ORDER BY DJ_ID");
            $stmt->execute(array(':DJ_ID' => $_SESSION['DJ_ID']));
            $djs = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des identifiants des DJ :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="DJ_ID">
            <option value="0">Choisir un DJ</option>
            <?php
            foreach ($djs as $dj) {
                echo "<option value='" . $dj['DJ_ID'] . "'>" . $dj['DJ_ID'] . "</option>";
            }
            ?>
        </select>

        <?php
        // =============================================================================================================
        try {
            $stmt = $bdd->prepare("SELECT THEME_NAME FROM THEME ORDER BY THEME_NAME");
            $stmt->execute();
            $themes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des thèmes :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="THEME_NAME">
            <option value="">Choisir un thème</option>
            <?php foreach ($themes as $theme): ?>
                <option value="<?php echo $theme['THEME_NAME']; ?>"><?php echo $theme['THEME_NAME']; ?></option>
            <?php endforeach; ?>
        </select>

        <input type='text' name='EVENT_TYPE' placeholder='Type'>

        <?php
        // =============================================================================================================
        try {
            $stmt = $bdd->prepare("SELECT * FROM LOCATION ORDER BY LOCATION_ID");
            $stmt->execute();
            $locations = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des identifiants des location :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="LOCATION_ID">
            <option value="">Choisir une location</option>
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
            $stmt = $bdd->prepare("SELECT PLAYLIST_NAME FROM PLAYLIST ORDER BY PLAYLIST_NAME");
            $stmt->execute();
            $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Erreur lors de la récupération des playlists :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="PLAYLIST_NAME">
            <option value="">Choisir une playlist</option>
            <option value="1">Aucune playlist</option>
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
            echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_NAME = '" . $_POST['EVENT_NAME'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "La modification du nom a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification de la date /!\ la nouvelle date doit être future + n'engendre aucun conflit horaire pour les employés
    // faute dans conflit horaire DJ et planner + pas manager + CD
    if (isset($_POST['EVENT_DATE']) && ($_POST['EVENT_DATE'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $event_date = strtotime($_POST['EVENT_DATE']);
            $current_time = time();
            if ($event_date < $current_time) {
                echo "Veuillez sélectionner une date future.<br>";
                echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                exit(); // terminer le script pour éviter d'autres affichages indésirables
            } else { /*
           if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == 0)) {
               $req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_DATE = '" . $_POST['EVENT_DATE'] . "'");
               $demande = $req->fetch(PDO::FETCH_ASSOC);
               $req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
               $actuel = $req->fetch(PDO::FETCH_ASSOC);
               if ($demande['EVENT_ID_MANAGER'] == $actuel['EVENT_ID_MANAGER']) {
                   echo "Date : La date sélectionnée engendre un conflit horaire pour le manager actuel de l'évènement.<br>";
                   echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                   //exit(); // terminer le script pour éviter d'autres affichages indésirables
               }
           }*/

                if (isset($_POST['PLANNER_ID']) && ($_POST['PLANNER_ID'] == 0)) {
                    $req = $bdd->query("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_DATE = '" . $_POST['EVENT_DATE'] . "'");
                    $demande = $req->fetch(PDO::FETCH_ASSOC);
                    $req = $bdd->query("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
                    $actuel = $req->fetch(PDO::FETCH_ASSOC);
                    if ($demande['EVENT_ID_PLANNER'] == $actuel['EVENT_ID_PLANNER']) {
                        echo "Date : La date sélectionnée engendre un conflit horaire pour le planner actuel de l'évènement.<br>";
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        //exit(); // terminer le script pour éviter d'autres affichages indésirables
                    }
                }

                if (isset($_POST['DJ_ID']) && ($_POST['DJ_ID'] == 0)) {
                    $req = $bdd->query("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_DATE = '" . $_POST['EVENT_DATE'] . "'");
                    $demande = $req->fetch(PDO::FETCH_ASSOC);
                    $req = $bdd->query("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
                    $actuel = $req->fetch(PDO::FETCH_ASSOC);
                    if ($demande['EVENT_ID_DJ'] == $actuel['EVENT_ID_DJ']) {
                        echo "Date : La date sélectionnée engendre un conflit horaire pour le DJ actuel de l'évènement.<br>";
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        //exit(); // terminer le script pour éviter d'autres affichages indésirables
                    }
                }

                $req = $bdd->query("UPDATE EVENT SET EVENT_DATE = '" . $_POST['EVENT_DATE'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
                echo "La modification de la date a été effectuée.<br>";
                echo "Veuillez patienter pour la mise à jour de la page.<br>";
                echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            }
        }
    }

    // Modification du description (random)
    if (isset($_POST['EVENT_DESCRIPTION']) && ($_POST['EVENT_DESCRIPTION'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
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
            echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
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
            echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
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
                            )";

                // Exécution de la requête
                $result = $bdd->query($query);

                // Vérification du résultat
                if ($result && $result->rowCount() > 0) {
                    // Le DJ est supervisé par le nouveau manager
                    $djId = $result->fetch(PDO::FETCH_ASSOC)['EVENT_ID_PLANNER'];
                    echo "Le planner actuel (ID $djId) est supervisé par le nouveau manager sélectionné.<br>";
                } else {
                    // Le DJ n'est pas supervisé par le nouveau manager
                    echo "Le planner actuel n'est pas supervisé par le nouveau manager sélectionné.<br>";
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

                // Vérification du résultat
                if ($result && $result->rowCount() > 0) {
                    // Le DJ est supervisé par le nouveau manager
                    $djId = $result->fetch(PDO::FETCH_ASSOC)['EVENT_ID_DJ'];
                    echo "Le DJ actuel (ID $djId) est supervisé par le nouveau manager sélectionné.<br>";
                } else {
                    // Le DJ n'est pas supervisé par le nouveau manager
                    echo "Le DJ actuel n'est pas supervisé par le nouveau manager sélectionné.<br>";
                    echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit();
                }
            }

            // vérification de l'emploi du temps du manager
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $date = $req->fetch(PDO::FETCH_ASSOC);

            $req = $bdd->prepare("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $manager = $req->fetch(PDO::FETCH_ASSOC);

            if ($manager && $manager['EVENT_ID_MANAGER'] == $_POST['MANAGER_ID']) {
                echo "Manager : Le manager sélectionné est déjà pris par un autre événement à cette même date.<br>";
                //exit();
            }
            // update du nouveau manager
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_MANAGER = '" . $_POST['MANAGER_ID'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "Manager : La modification du manager a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du Planner /!\ un seul par jour + vérification supervision
    if (isset($_POST['PLANNER_ID']) && ($_POST['PLANNER_ID'] != "") && ($_POST['PLANNER_ID'] != 0)) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            // vérification de la supervision
            $req = $bdd->query("SELECT SUPERVISION_ID_MANAGER FROM SUPERVISION WHERE SUPERVISION_ID_EMPLOYEE = " . $_POST['PLANNER_ID']);
            $supervision = $req->fetch(PDO::FETCH_ASSOC);
            $req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            $manager = $req->fetch(PDO::FETCH_ASSOC);
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $_POST['MANAGER_ID']) {
                    echo "Planner : Le manager que vous souhaitez sélectionner ne supervise pas le planner sélectionné.<br>";
                }
            }
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == "0")) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $manager['EVENT_ID_MANAGER']) {
                    echo "Planner : Bien essayé mais le planner sélectionné n'est pas supervisé par le manager actuel.<br>";
                    echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit(); // terminer le script pour éviter d'autres affichages indésirables
                }
            }
            // vérification de l'emploi du temps du planner
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $date = $req->fetch(PDO::FETCH_ASSOC);

            $req = $bdd->prepare("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $planner = $req->fetch(PDO::FETCH_ASSOC);

            if ($planner && $planner['EVENT_ID_PLANNER'] == $_POST['PLANNER_ID']) {
                echo "Planner : Le planner sélectionné est déjà pris par un autre événement à cette même date.<br>";
                //exit();
            }
            // update du nouveau planner
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_PLANNER = '" . $_POST['PLANNER_ID'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "Planner : La modification du planner a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du DJ /!\ un seul par jour + vérification supervision
    if (isset($_POST['DJ_ID']) && ($_POST['DJ_ID'] != "") && ($_POST['DJ_ID'] != 0)) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            // vérification de la supervision
            $req = $bdd->query("SELECT SUPERVISION_ID_MANAGER FROM SUPERVISION WHERE SUPERVISION_ID_EMPLOYEE = " . $_POST['DJ_ID']);
            $supervision = $req->fetch(PDO::FETCH_ASSOC);
            $req = $bdd->query("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            $manager = $req->fetch(PDO::FETCH_ASSOC);
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $_POST['MANAGER_ID']) {
                    echo "DJ : Le manager que vous souhaitez sélectionner ne supervise pas le DJ sélectionné.<br>";
                }
            }
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == "0")) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $manager['EVENT_ID_MANAGER']) {
                    echo "DJ : Bien essayé mais le DJ sélectionné n'est pas supervisé par le manager actuel.<br>";
                    echo '<meta http-equiv="refresh" content="10;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit(); // terminer le script pour éviter d'autres affichages indésirables
                }
            }

            // vérification de l'emploi du temps du DJ
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $date = $req->fetch(PDO::FETCH_ASSOC);

            $req = $bdd->prepare("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $dj = $req->fetch(PDO::FETCH_ASSOC);

            if ($dj && $dj['EVENT_ID_DJ'] == $_POST['DJ_ID']) {
                echo "DJ : Le DJ sélectionné est déjà pris par un autre événement à cette même date.<br>";
                //exit();
            }

            // vérification table spécialisation : non
    
            // update du nouveau DJ
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_DJ = '" . $_POST['DJ_ID'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "DJ : La modification du DJ a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du thème /!\ vérification de la table SUITABLEFOR
    if (isset($_POST['THEME_NAME']) && ($_POST['THEME_NAME'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            // l'utilisateur sélectionne également une nouvelle playlist en même temps
            if (isset($_POST['PLAYLIST_NAME']) && ($_POST['PLAYLIST_NAME'] != "") && ($_POST['PLAYLIST_NAME'] != 1)) { // si $_POST['PLAYLIST_NAME'] = 1, sélection de "aucune playlist" par l'utilisateur
                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_PLAYLIST FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_THEME = ?");
                $req->execute(array($_POST['THEME_NAME']));
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if ($demande['SUITABLEFOR_NAME_PLAYLIST'] != $_POST['PLAYLIST_NAME']) {
                    echo "La playlist sélectionnée ne convient pas pour le thème sélectionné.<br>";
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit();
                }
            } else {
                // l'utilisateur sélectionne uniquement un nouveau thème
                $req = $bdd->prepare("SELECT EVENT_PLAYLIST_NAME FROM EVENT WHERE EVENT_ID = ?");
                $req->execute(array($_POST['EVENT_ID']));
                $actuel = $req->fetch(PDO::FETCH_ASSOC);

                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_PLAYLIST FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_THEME = ?");
                $req->execute(array($_POST['THEME_NAME']));
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if ($actuel['EVENT_PLAYLIST_NAME'] != "") { //si aucune playlist enregistrée => pas de souci
                    if (strtolower($actuel['EVENT_PLAYLIST_NAME']) != strtolower($demande['SUITABLEFOR_NAME_PLAYLIST'])) { // conversion en minuscule pour éviter les problèmes de casse
                        echo "Le thème sélectionné ne convient pas pour la playlist actuelle de l'évènement.<br>";
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        //exit();
                    }
                }
            }
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_THEME_NAME = ? WHERE EVENT_ID = ?");
            $req->execute(array($_POST['THEME_NAME'], $_POST['EVENT_ID']));

            echo "La modification du thème a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du type d'évènement (random)
    if (isset($_POST['EVENT_TYPE']) && ($_POST['EVENT_TYPE'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_TYPE = '" . $_POST['EVENT_TYPE'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "La modification du type d'évènement a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du Location  /!\ attibut facultatif (possibilité de supprimer la valeur existante ou laisser une valeur nulle)
    // L'option "No location" a une valeur de 0
    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_ID'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $locationId = $_POST['LOCATION_ID'];
            // Mise à jour de la playlist de l'événement
            $eventId = $_POST['EVENT_ID'];
            $stmt = $bdd->prepare("UPDATE EVENT SET EVENT_ID_LOCATION = :locationId WHERE EVENT_ID = :eventId");
            $stmt->bindParam(':locationId', $locationId);
            $stmt->bindParam(':eventId', $eventId);
            $stmt->execute();
            echo "La modification de la localisation a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification des Rental fees /!\ attibut facultatif (possibilité de supprimer la valeur existante ou laisser une valeur nulle)
    if (isset($_POST['EVENT_RENTAL_FEES']) && ($_POST['EVENT_RENTAL_FEES'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // terminer le script pour éviter d'autres affichages indésirables
        } else {
            $req = $bdd->query("UPDATE EVENT SET EVENT_RENTAL_FEES = '" . $_POST['EVENT_RENTAL_FEES'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo "La modification des frais a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // Modification du Playlist /!\ vérification de la table SUITABLEFOR + attibut facultatif (possibilité de supprimer la playlist présente et laisser la case vide)
    if (isset($_POST['PLAYLIST_NAME']) && ($_POST['PLAYLIST_NAME'] != "")) {
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo "Veuillez sélectionner un identifiant avant toute modification.";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit(); // Terminer le script pour éviter d'autres affichages indésirables
        } else {
            // Supprimer la playlist et laisser la case vide
            $playlistName = $_POST['PLAYLIST_NAME'];
            if ($playlistName == 1) {
                $playlistName = "";
            } else {
                // vérification de la table SUITABLEFOR uniquement si l'utilisateur n'a pas sélectionné "Aucune playlist" 
                // vérification si l'utilisateur modifie uniquement la playlist (la modification simultanée est testée dans la section thème)
                $req = $bdd->prepare("SELECT EVENT_THEME_NAME FROM EVENT WHERE EVENT_ID = ?");
                $req->execute(array($_POST['EVENT_ID']));
                $actuel = $req->fetch(PDO::FETCH_ASSOC);

                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_THEME FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_PLAYLIST = ?");
                $req->execute(array($_POST['PLAYLIST_NAME']));
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if (strtolower($actuel['EVENT_THEME_NAME']) != strtolower($demande['SUITABLEFOR_NAME_THEME'])) { // conversion en minuscule pour éviter les problèmes de casse
                    echo "La playlist sélectionnée ne convient pas pour le thème actuel de l'évènement.<br>";
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    //exit();
                }
            }

            // vérification que le nombre de copies de CD disponibles est suffisant pour le changement de playlist
    
            // Mise à jour de la playlist de l'événement
            $eventId = $_POST['EVENT_ID'];
            $stmt = $bdd->prepare("UPDATE EVENT SET EVENT_PLAYLIST_NAME = :playlistName WHERE EVENT_ID = :eventId");
            $stmt->bindParam(':playlistName', $playlistName);
            $stmt->bindParam(':eventId', $eventId);
            $stmt->execute();
            echo "La modification de la playlist a été effectuée.<br>";
            echo "Veuillez patienter pour la mise à jour de la page.<br>";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    ?>
    </br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Retour">
    </form>
</body>

</html>