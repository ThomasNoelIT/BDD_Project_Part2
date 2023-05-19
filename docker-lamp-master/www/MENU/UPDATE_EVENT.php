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

<!-- ============================ PAGE TITLE ======================================================================================================================================== -->

<head>
    <title>EVENT UPDATE</title>
</head>

<body>
    <h1>EVENT UPDATE</h1>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');

    //<!-- ================================================================================================================================================================================= -->
    //<!-- ============================================================== DISPLAY SECTION =================================================================================================== -->
    //<!-- ================================================================================================================================================================================= -->
    
    // ============================ Selection of future events and their attributes =================================================================================================== -->
    try {
        $bdd->beginTransaction();
        $stmt = $bdd->prepare("SELECT EVENT_ID, EVENT_NAME, EVENT_DATE, EVENT_DESCRIPTION, EVENT_ID_CLIENT, EVENT_ID_MANAGER, EVENT_ID_PLANNER,
            EVENT_ID_DJ, EVENT_THEME_NAME, EVENT_TYPE, EVENT_ID_LOCATION, EVENT_RENTAL_FEES, EVENT_PLAYLIST_NAME FROM EVENT WHERE EVENT_DATE >= NOW() LOCK IN SHARE MODE");
        $stmt->execute(array(':EVENT_ID' => $_POST['EVENT_ID']));
        $bdd->commit();
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error when retrieving events : " . $e->getMessage();
        exit();
    }
    ?>

    <!-- ============================ Displaying of future events and their attributes =================================================================================================== -->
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

    <!-- ================================================================================================================================================================================= -->
    <!-- ============================================================== CHOICE SECTION =================================================================================================== -->
    <!-- ================================================================================================================================================================================= -->

    <br>
    <!-- ============================ Drop-down list of the events' ID =================================================================================================== -->
    <?php
    try {
        $bdd->beginTransaction();
        $stmt = $bdd->prepare("SELECT EVENT_ID FROM EVENT WHERE EVENT_DATE >= NOW() LOCK IN SHARE MODE");
        $stmt->execute(array(':EVENT_ID' => $_SESSION['EVENT_ID']));
        $bdd->commit();
        $tracks = $stmt->fetchAll();

    } catch (PDOException $e) {
        echo "Error when retrieving future event identifiers :" . $e->getMessage();
        exit();
    }
    ?>

    <label for="event">Choose the identifier of the event to be modified :</label>
    <form method="post" action="UPDATE_EVENT.php">
        <select name="EVENT_ID">
            <option value="0">Select an identifier</option>
            <?php
            foreach ($tracks as $track) {
                echo "<option value='" . $track['EVENT_ID'] . "'>" . $track['EVENT_ID'] . "</option>";
            }
            ?>
        </select>
        <br>
        <br>

        <!-- ============================ Box for the events' name & date & description =================================================================================================== -->
        <input type='text' name='EVENT_NAME' placeholder='Name'>
        <input type='date' name='EVENT_DATE' placeholder='Date'>
        <input type='text' name='EVENT_DESCRIPTION' placeholder='Description'>

        <!-- ============================ Drop-down list of the clients' ID =================================================================================================== -->
        <?php
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT CLIENT_NUMBER FROM CLIENT ORDER BY CLIENT_NUMBER LOCK IN SHARE MODE");
            $stmt->execute(array(':CLIENT_NUMBER' => $_SESSION['CLIENT_NUMBER']));
            $bdd->commit();
            $clients = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error when retrieving clients' identifiers :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="CLIENT_NUMBER">
            <option value="0">Select a client</option>
            <?php
            foreach ($clients as $client) {
                echo "<option value='" . $client['CLIENT_NUMBER'] . "'>" . $client['CLIENT_NUMBER'] . "</option>";
            }
            ?>
        </select>

        <!-- ============================ Drop-down list of the managers' ID =================================================================================================== -->
        <?php
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT MANAGER_ID FROM MANAGER ORDER BY MANAGER_ID LOCK IN SHARE MODE");
            $stmt->execute(array(':MANAGER_ID' => $_SESSION['MANAGER_ID']));
            $bdd->commit();
            $managers = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error when retrieving managers' identifiers :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="MANAGER_ID">
            <option value="0">Select a manager</option>
            <?php
            foreach ($managers as $manager) {
                echo "<option value='" . $manager['MANAGER_ID'] . "'>" . $manager['MANAGER_ID'] . "</option>";
            }
            ?>
        </select>

        <!-- ============================ Drop-down list of the planners' ID =================================================================================================== -->
        <?php
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT PLANNER_ID FROM PLANNER ORDER BY PLANNER_ID LOCK IN SHARE MODE");
            $stmt->execute(array(':PLANNER_ID' => $_SESSION['PLANNER_ID']));
            $bdd->commit();
            $planeners = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error when retrieving planners' identifiers :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="PLANNER_ID">
            <option value="0">Select a planner</option>
            <?php
            foreach ($planeners as $planener) {
                echo "<option value='" . $planener['PLANNER_ID'] . "'>" . $planener['PLANNER_ID'] . "</option>";
            }
            ?>
        </select>

        <!-- ============================ Drop-down list of the DJs' ID =================================================================================================== -->
        <?php
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT DJ_ID FROM DJ ORDER BY DJ_ID LOCK IN SHARE MODE");
            $stmt->execute(array(':DJ_ID' => $_SESSION['DJ_ID']));
            $bdd->commit();
            $djs = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error when retrieving DJs' identifiers :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="DJ_ID">
            <option value="0">Select a DJ</option>
            <?php
            foreach ($djs as $dj) {
                echo "<option value='" . $dj['DJ_ID'] . "'>" . $dj['DJ_ID'] . "</option>";
            }
            ?>
        </select>

        <!-- ============================ Drop-down list of the themes' name =================================================================================================== -->
        <?php
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT THEME_NAME FROM THEME ORDER BY THEME_NAME LOCK IN SHARE MODE");
            $stmt->execute();
            $bdd->commit();
            $themes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error when retrieving themes :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="THEME_NAME">
            <option value="">Select a theme</option>
            <?php foreach ($themes as $theme): ?>
                <option value="<?php echo $theme['THEME_NAME']; ?>"><?php echo $theme['THEME_NAME']; ?></option>
            <?php endforeach; ?>
        </select>

        <!-- ============================ Box for the event's type =================================================================================================== -->
        <input type='text' name='EVENT_TYPE' placeholder='Type'>

        <!-- ============================ Drop-down list of locations =================================================================================================== -->
        <?php
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT * FROM LOCATION ORDER BY LOCATION_ID LOCK IN SHARE MODE");
            $stmt->execute();
            $bdd->commit();
            $locations = $stmt->fetchAll();

        } catch (PDOException $e) {
            echo "Error when retrieving locations :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="LOCATION_ID">
            <option value="">Select a location</option>
            <option value="0">No location</option> <!-- The user may not yet have decided on the location -->
            <?php
            foreach ($locations as $location) { //For clarity, the entire address is displayed
                echo "<option value='" . $location['LOCATION_ID'] . "'>" . $location['LOCATION_ID'] .
                    ' / ' . $location['LOCATION_STREET'] . ' / ' . $location['LOCATION_CITY'] .
                    ' / ' . $location['LOCATION_ZIPCODE'] . ' / ' . $location['LOCATION_COUNTRY'] .
                    ' / ' . $location['LOCATION_COMMENT'] . "</option>";
            }
            ?>
        </select>

        <!-- ============================ Box for the rental fees =================================================================================================== -->
        <input type='text' name='EVENT_RENTAL_FEES' placeholder='Rental fees'>

        <!-- ============================ Drop-down list of the playlists' names =================================================================================================== -->
        <?php
        try {
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("SELECT PLAYLIST_NAME FROM PLAYLIST ORDER BY PLAYLIST_NAME LOCK IN SHARE MODE");
            $stmt->execute();
            $bdd->commit();
            $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            echo "Error when retrieving playlists :" . $e->getMessage();
            exit();
        }
        ?>
        <select name="PLAYLIST_NAME">
            <option value="">Select a playlist*</option>
            <option value="1">No playlist</option> <!-- The user may not yet have decided on the palylist -->
            <?php foreach ($playlists as $playlist): ?>
                <option value="<?php echo $playlist['PLAYLIST_NAME']; ?>"><?php echo $playlist['PLAYLIST_NAME']; ?></option>
            <?php endforeach; ?>
        </select>

        <!-- ============================ Submit =================================================================================================== -->
        <br>
        <br>
        <input type='submit' value='Submit'>
    </form>

    <!-- ================================================================================================================================================================================= -->
    <!-- ============================================================== UPDATE SECTION =================================================================================================== -->
    <!-- ================================================================================================================================================================================= -->

    <?php
    // ============================ Event's name update ===================================================================================================
    if (isset($_POST['EVENT_NAME']) && ($_POST['EVENT_NAME'] != "")) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {
            // no constraint on the new name
            $bdd->beginTransaction();
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_NAME = :eventName WHERE EVENT_ID = :eventID");
            $req->bindParam(':eventName', $_POST['EVENT_NAME']);
            $req->bindParam(':eventID', $_POST['EVENT_ID']);
            $req->execute();
            $bdd->commit();
            echo '<span style="color: green;">The name change has been made.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's date update ===================================================================================================
    if (isset($_POST['EVENT_DATE']) && ($_POST['EVENT_DATE'] != "")) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // checking that the new date is in the future
            $event_date = strtotime($_POST['EVENT_DATE']);
            $current_time = time();
            if ($event_date < $current_time) {
                echo '<span style="color: red;">Please select a future date.</span><br>';
                echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                exit();
            } else {

                // checking that the new date does not create a time conflict for the planner
                if (isset($_POST['PLANNER_ID']) && ($_POST['PLANNER_ID'] == 0)) {
                    $bdd->beginTransaction();
                    $req = $bdd->prepare("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_DATE = :eventDate");
                    $req->bindParam(':eventDate', $_POST['EVENT_DATE']);
                    $req->execute();
                    $bdd->commit();
                    $demande = $req->fetch(PDO::FETCH_ASSOC);

                    $bdd->beginTransaction();
                    $req = $bdd->prepare("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_ID = :eventID");
                    $req->bindParam(':eventID', $_POST['EVENT_ID']);
                    $req->execute();
                    $bdd->commit();
                    $actuel = $req->fetch(PDO::FETCH_ASSOC);

                    if ($demande['EVENT_ID_PLANNER'] == $actuel['EVENT_ID_PLANNER']) {
                        echo '<span style="color: red;">The selected date creates a time conflict for the current event planner.</span><br>';
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        exit();
                    }
                }

                // checking that the new date does not create a time conflict for the DJ
                if (isset($_POST['DJ_ID']) && ($_POST['DJ_ID'] == 0)) {
                    $bdd->beginTransaction();
                    $req = $bdd->prepare("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_DATE = :eventDate");
                    $req->bindParam(':eventDate', $_POST['EVENT_DATE']);
                    $req->execute();
                    $bdd->commit();
                    $demande = $req->fetch(PDO::FETCH_ASSOC);

                    $bdd->beginTransaction();
                    $req = $bdd->prepare("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_ID = :eventID");
                    $req->bindParam(':eventID', $_POST['EVENT_ID']);
                    $req->execute();
                    $bdd->commit();
                    $actuel = $req->fetch(PDO::FETCH_ASSOC);
                    if ($demande['EVENT_ID_DJ'] == $actuel['EVENT_ID_DJ']) {
                        echo '<span style="color: red;">The selected date creates a time conflict for the current event DJ.</span><br>';
                        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                        exit();
                    }
                }

                $bdd->beginTransaction();
                $req = $bdd->prepare("UPDATE EVENT SET EVENT_DATE = :eventDate WHERE EVENT_ID = :eventID");
                $req->bindParam(':eventDate', $_POST['EVENT_DATE']);
                $req->bindParam(':eventID', $_POST['EVENT_ID']);
                $req->execute();
                $bdd->commit();
                echo '<span style="color: green;">The date change has been made.</span><br>';
                echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
                echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            }
        }
    }

    // ============================ Event's description update ===================================================================================================
    if (isset($_POST['EVENT_DESCRIPTION']) && ($_POST['EVENT_DESCRIPTION'] != "")) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // no constraint on the new description
            $bdd->beginTransaction();
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_DESCRIPTION = :eventDescription WHERE EVENT_ID = :eventID");
            $req->bindParam(':eventDescription', $_POST['EVENT_DESCRIPTION']);
            $req->bindParam(':eventID', $_POST['EVENT_ID']);
            $req->execute();
            $bdd->commit();
            echo '<span style="color: green;">The modification of the description has been made.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's client update ===================================================================================================
    if (isset($_POST['CLIENT_NUMBER']) && ($_POST['CLIENT_NUMBER'] != "") && ($_POST['CLIENT_NUMBER'] != 0)) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // no constraint on the new description
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("UPDATE EVENT SET EVENT_ID_CLIENT = :clientNumber WHERE EVENT_ID = :eventID");
            $stmt->bindParam(':clientNumber', $_POST['CLIENT_NUMBER']);
            $stmt->bindParam(':eventID', $_POST['EVENT_ID']);
            $stmt->execute();
            $bdd->commit();
            echo '<span style="color: green;">The modification of the client has been made.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's manager update ===================================================================================================
    if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // verification of the supervision of the planner by the new manager if the planner does not change at the same time
            if (isset($_POST['PLANNER_ID']) && $_POST['PLANNER_ID'] == 0) {
                $managerId = $_POST['MANAGER_ID'];
                $eventId = $_POST['EVENT_ID'];
                $query = "SELECT EVENT_ID_PLANNER
                          FROM EVENT
                          WHERE EVENT_ID = :eventId
                            AND EVENT_ID_PLANNER IN (
                              SELECT SUPERVISION_ID_EMPLOYEE
                              FROM SUPERVISION
                              WHERE SUPERVISION_ID_MANAGER = :managerId
                            )";
                $bdd->beginTransaction();
                $stmt = $bdd->prepare($query);
                $stmt->bindParam(':eventId', $eventId);
                $stmt->bindParam(':managerId', $managerId);
                $stmt->execute();
                $bdd->commit();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($result && count($result) > 0) { // The planner is supervised by the new manager
                    $plannerId = $result['EVENT_ID_PLANNER'];
                    echo '<span style="color: green;">The current planner (Planner ' . $plannerId . ') is supervised by the newly selected manager.</span><br>';
                } else { // The planner is not supervised by the new manager
                    echo '<span style="color: red;">The current planner is not supervised by the newly selected manager.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            }

            // verification of the supervision of the DJ by the new manager if the DJ does not change at the same time
            if (isset($_POST['DJ_ID']) && $_POST['DJ_ID'] == 0) {
                $managerId = $_POST['MANAGER_ID'];
                $eventId = $_POST['EVENT_ID'];
                $query = "SELECT EVENT_ID_DJ
                          FROM EVENT
                          WHERE EVENT_ID = :eventId
                            AND EVENT_ID_DJ IN (
                              SELECT SUPERVISION_ID_EMPLOYEE
                              FROM SUPERVISION
                              WHERE SUPERVISION_ID_MANAGER = :managerId
                            )";
                $bdd->beginTransaction();
                $stmt = $bdd->prepare($query);
                $stmt->bindParam(':eventId', $eventId);
                $stmt->bindParam(':managerId', $managerId);
                $stmt->execute();
                $bdd->commit();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($result && count($result) > 0) { // The DJ is supervised by the new manager
                    $djId = $result['EVENT_ID_DJ'];
                    echo '<span style="color: green;">The current DJ (ID ' . $djId . ') is supervised by the newly selected manager.</span><br>';
                } else { // The DJ is not supervised by the new manager
                    echo '<span style="color: red;">The current DJ is not supervised by the newly selected manager.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            }

            // update of the new manager
            $req = $bdd->query("UPDATE EVENT SET EVENT_ID_MANAGER = '" . $_POST['MANAGER_ID'] . "' WHERE EVENT_ID = " . $_POST['EVENT_ID']);
            echo '<span style="color: green;"><br>The modification of the manager has been made.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's planner update ===================================================================================================
    if (isset($_POST['PLANNER_ID']) && ($_POST['PLANNER_ID'] != "") && ($_POST['PLANNER_ID'] != 0)) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT SUPERVISION_ID_MANAGER FROM SUPERVISION WHERE SUPERVISION_ID_EMPLOYEE = :plannerId");
            $req->bindParam(':plannerId', $_POST['PLANNER_ID']);
            $req->execute();
            $bdd->commit();
            $supervision = $req->fetch(PDO::FETCH_ASSOC);
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = :eventId");
            $req->bindParam(':eventId', $_POST['EVENT_ID']);
            $req->execute();
            $bdd->commit();
            $manager = $req->fetch(PDO::FETCH_ASSOC);

            // checking the supervision of the planner if the manager changes at the same time
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $_POST['MANAGER_ID']) {
                    echo '<span style="color: red;">The manager you want to select does not supervise the selected planner.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            }
            // checking the supervision of the planner if the manager does not change at the same time
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == "0")) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $manager['EVENT_ID_MANAGER']) {
                    echo '<span style="color: red;">Nice try but the selected planner is not supervised by the current manager.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            }

            // checking the planner's timetable
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            $date = $req->fetch(PDO::FETCH_ASSOC);
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_ID_PLANNER FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            $planner = $req->fetch(PDO::FETCH_ASSOC);

            if ($planner && $planner['EVENT_ID_PLANNER'] == $_POST['PLANNER_ID']) {
                echo '<span style="color: red;">The selected planner is already busy with another event on the same date.</span><br>';
                echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                exit();
            }

            // update of the new planner
            $bdd->beginTransaction();
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_ID_PLANNER = :planner_id WHERE EVENT_ID = :event_id");
            $req->execute(array(':planner_id' => $_POST['PLANNER_ID'], ':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            echo '<span style="color: green;">The planner has been modified.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's DJ update ===================================================================================================
    if (isset($_POST['DJ_ID']) && ($_POST['DJ_ID'] != "") && ($_POST['DJ_ID'] != 0)) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT SUPERVISION_ID_MANAGER FROM SUPERVISION WHERE SUPERVISION_ID_EMPLOYEE = :dj_id");
            $req->execute(array(':dj_id' => $_POST['DJ_ID']));
            $bdd->commit();
            $supervision = $req->fetch(PDO::FETCH_ASSOC);
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_ID_MANAGER FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            $manager = $req->fetch(PDO::FETCH_ASSOC);


            // checking the supervision of the DJ if the manager changes at the same time
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] != "") && ($_POST['MANAGER_ID'] != 0)) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $_POST['MANAGER_ID']) {
                    echo '<span style="color: red;">The manager you want to select does not supervise the selected DJ.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            }
            // checking the supervision of the DJ if the manager does not change at the same time
            if (isset($_POST['MANAGER_ID']) && ($_POST['MANAGER_ID'] == "0")) {
                if ($supervision['SUPERVISION_ID_MANAGER'] != $manager['EVENT_ID_MANAGER']) {
                    echo '<span style="color: red;">Nice try but the selected DJ is not supervised by the current manager.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            }

            // checking the DJ's timetable
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            $date = $req->fetch(PDO::FETCH_ASSOC);
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_ID_DJ FROM EVENT WHERE EVENT_DATE = :event_date AND EVENT_ID != :event_id");
            $req->execute(array(':event_date' => $date['EVENT_DATE'], ':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            $dj = $req->fetch(PDO::FETCH_ASSOC);

            if ($dj && $dj['EVENT_ID_DJ'] == $_POST['DJ_ID']) {
                echo '<span style="color: red;">The selected DJ is already busy with another event on the same date.</span><br>';
                echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                exit();
            }

            // update of the DJ
            $bdd->beginTransaction();
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_ID_DJ = :dj_id WHERE EVENT_ID = :event_id");
            $req->execute(array(':dj_id' => $_POST['DJ_ID'], ':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            echo '<span style="color: green;">The DJ has been modified.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's theme update ===================================================================================================
    if (isset($_POST['THEME_NAME']) && ($_POST['THEME_NAME'] != "")) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // checking the SUITABLEFOR table if the user also selects a new playlist at the same time
            if (isset($_POST['PLAYLIST_NAME']) && ($_POST['PLAYLIST_NAME'] != "") && ($_POST['PLAYLIST_NAME'] != 1)) { // if $_POST['PLAYLIST_NAME'] = 1, selection of "no playlist" by the user
                $bdd->beginTransaction();
                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_PLAYLIST FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_THEME = ?");
                $req->execute(array($_POST['THEME_NAME']));
                $bdd->commit();
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if ($demande['SUITABLEFOR_NAME_PLAYLIST'] != $_POST['PLAYLIST_NAME']) {
                    echo '<span style="color: red;">The selected playlist is not suitable for the selected theme.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            } else {

                // checking the SUITABLEFOR table if the user selects only a new theme
                $bdd->beginTransaction();
                $req = $bdd->prepare("SELECT EVENT_PLAYLIST_NAME FROM EVENT WHERE EVENT_ID = ?");
                $req->execute(array($_POST['EVENT_ID']));
                $bdd->commit();
                $actuel = $req->fetch(PDO::FETCH_ASSOC);
                $bdd->beginTransaction();
                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_PLAYLIST FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_THEME = ?");
                $req->execute(array($_POST['THEME_NAME']));
                $bdd->commit();
                $demande = $req->fetch(PDO::FETCH_ASSOC);

                if (isset($_POST['PLAYLIST_NAME']) && ($_POST['PLAYLIST_NAME'] != 1)) { // if $_POST['PLAYLIST_NAME'] = 1, selection of "no playlist" by the user
                    if ($actuel['EVENT_PLAYLIST_NAME'] != "") { // if no playlist recorded => no problem
                        if (strtolower($actuel['EVENT_PLAYLIST_NAME']) != strtolower($demande['SUITABLEFOR_NAME_PLAYLIST'])) { // conversion to lower case to avoid case problems
                            echo '<span style="color: red;">The selected theme is not suitable for the current event playlist.</span><br>';
                            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                            exit();
                        }
                    }
                }
            }

            // update of the theme
            $bdd->beginTransaction();
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_THEME_NAME = :theme_name WHERE EVENT_ID = :event_id");
            $req->execute(array(':theme_name' => $_POST['THEME_NAME'], ':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            echo '<span style="color: green;">The theme change has been made.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's type update ===================================================================================================
    if (isset($_POST['EVENT_TYPE']) && ($_POST['EVENT_TYPE'] != "")) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // no constraint on the new type
            $bdd->beginTransaction();
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_TYPE = :event_type WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_type' => $_POST['EVENT_TYPE'], ':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            echo '<span style="color: green;">The event type has been changed.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's location update ===================================================================================================
    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_ID'] != "")) { // The "No location" option has a value of 0 because of optional attribute (possibility to delete the existing value or leave a null value)
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // update of the new location
            $locationId = $_POST['LOCATION_ID'];
            $eventId = $_POST['EVENT_ID'];
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("UPDATE EVENT SET EVENT_ID_LOCATION = :locationId WHERE EVENT_ID = :eventId");
            $stmt->bindParam(':locationId', $locationId);
            $stmt->bindParam(':eventId', $eventId);
            $stmt->execute();
            $bdd->commit();
            echo '<span style="color: green;">La modification de la localisation a été effectuée.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's rental fees update ===================================================================================================
    if (isset($_POST['EVENT_RENTAL_FEES']) && ($_POST['EVENT_RENTAL_FEES'] != "")) { // The user can select 0 because of optional attribute (possibility to delete the existing value or leave a null value)
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // upadte of the new rental fees
            $bdd->beginTransaction();
            $req = $bdd->prepare("UPDATE EVENT SET EVENT_TYPE = :event_type WHERE EVENT_ID = :event_id");
            $req->execute(array(':event_type' => $_POST['EVENT_TYPE'], ':event_id' => $_POST['EVENT_ID']));
            $bdd->commit();
            echo '<span style="color: green;">The rental fees change has been made.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    // ============================ Event's playlist update ===================================================================================================
    if (isset($_POST['PLAYLIST_NAME']) && ($_POST['PLAYLIST_NAME'] != "")) {
        // checking an event identifier is selected
        if (isset($_POST['EVENT_ID']) && ($_POST['EVENT_ID'] == 0)) {
            echo '<span style="color: red;">Please select a event identifier before making any changes.</span><br>';
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
            exit();
        } else {

            // Delete the playlist and leave the box empty because of optional attribute (possibility to delete the existing value or leave a null value)
            $playlistName = $_POST['PLAYLIST_NAME'];
            if ($playlistName == 1) { //the "no playlist" option has a value of 1
                $playlistName = "";
            } else {

                // checking the SUITABLEFOR table only if the user has not selected "No playlist". 
                // checking if the user only modifies the playlist (simultaneous modification is tested in the theme section)
                $bdd->beginTransaction();
                $req = $bdd->prepare("SELECT EVENT_THEME_NAME FROM EVENT WHERE EVENT_ID = :event_id");
                $req->execute(array(':event_id' => $_POST['EVENT_ID']));
                $bdd->commit();
                $actuel = $req->fetch(PDO::FETCH_ASSOC);
                $bdd->beginTransaction();
                $req = $bdd->prepare("SELECT SUITABLEFOR_NAME_THEME FROM SUITABLEFOR WHERE SUITABLEFOR_NAME_PLAYLIST = :playlist_name");
                $req->execute(array(':playlist_name' => $_POST['PLAYLIST_NAME']));
                $bdd->commit();
                $demande = $req->fetch(PDO::FETCH_ASSOC);
                if (strtolower($actuel['EVENT_THEME_NAME']) != strtolower($demande['SUITABLEFOR_NAME_THEME'])) { // conversion to lower case to avoid case problems
                    echo '<span style="color: red;">The selected playlist is not suitable for the current theme of the event.</span><br>';
                    echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_EVENT.php">';
                    exit();
                }
            }

            // checking that the number of available CD copies is sufficient for the playlist change
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = ?");
            $req->execute(array($_POST['EVENT_ID']));
            $bdd->commit();
            $eventDate = $req->fetch(PDO::FETCH_ASSOC)['EVENT_DATE']; // to get the event's date
    
            $playlistName = $_POST['PLAYLIST_NAME'];
            $query = $bdd->prepare("SELECT CD.CD_NUMBER, CD.COPIES
                                    FROM EVENT
                                    INNER JOIN CONTAINS ON CONTAINS.CONTAINS_PLAYLIST = EVENT.EVENT_PLAYLIST_NAME
                                    INNER JOIN CD ON CD.CD_NUMBER = CONTAINS.CONTAINS_CD_NUMBER
                                    WHERE EVENT.EVENT_DATE = :eventDate AND EVENT.EVENT_PLAYLIST_NAME = :playlistName");
            $bdd->beginTransaction();
            $query->bindParam(':eventDate', $eventDate);
            $query->bindParam(':playlistName', $playlistName);
            $query->execute();
            $bdd->commit();
            $usedCDs = $query->fetchAll(PDO::FETCH_ASSOC);

            $cdCounts = array_count_values(array_column($usedCDs, 'CD_NUMBER'));
            foreach ($cdCounts as $cdNumber => $count) {
                echo "CD number : $cdNumber <br>";
                if (isset($usedCDs[$cdNumber])) {
                    $copies = $usedCDs[$cdNumber]['COPIES'];
                    $ratio = $count / $copies;
                    if ($ratio > $copies) {
                        echo '<span style="color: red;">Warning: The number of copies used is greater than the total number of copies.</span><br>';
                        echo "Please buy a new copy or change the event.<br><br>";
                    }
                }
            }

            // checking if the DJ is the most specialised for this new playlist via SPECIALISATION table
            $bdd->beginTransaction();
            $req = $bdd->prepare("SELECT EVENT_DATE FROM EVENT WHERE EVENT_ID = ?");
            $req->execute(array($_POST['EVENT_ID']));
            $bdd->commit();
            $eventDate = $req->fetch(PDO::FETCH_ASSOC)['EVENT_DATE'];
            // SQL query to obtain the values of SPECIALISATION_ID_DJ with their occurrences
            $sql = "SELECT SPECIALISATION_ID_DJ, COUNT(SPECIALISATION_ID_DJ) AS occurrences
                    FROM SPECIALISATION
                    WHERE SPECIALISATION_NAME_GENRE IN (
                        SELECT DISTINCT SONG_GENRE
                        FROM SONG
                        WHERE SONG_CD_NUMBER IN (
                            SELECT DISTINCT CONTAINS_CD_NUMBER
                            FROM CONTAINS
                            WHERE CONTAINS_PLAYLIST = (
                                SELECT EVENT_PLAYLIST_NAME
                                FROM EVENT
                                WHERE EVENT_ID = :eventID
                            )
                        )
                        AND SONG_TRACK_NUMBER IN (
                            SELECT DISTINCT CONTAINS_TRACK_NUMBER
                            FROM CONTAINS
                            WHERE CONTAINS_PLAYLIST = (
                                SELECT EVENT_PLAYLIST_NAME
                                FROM EVENT
                                WHERE EVENT_ID = :eventID
                            )
                        )
                    )
                    GROUP BY SPECIALISATION_ID_DJ";
            $bdd->beginTransaction();
            $stmt = $bdd->prepare($sql);
            $stmt->bindParam(':eventID', $_POST['EVENT_ID']);
            $stmt->execute();
            $bdd->commit();
            $specialisationOccurrences = array(); // Build an associative array with values and occurrences
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $specialisationOccurrences[$row['SPECIALISATION_ID_DJ']] = $row['occurrences'];
            }
            // SQL query to obtain the DJs already occupied (except the one of the event being modified) for the specified date
            $eventSql = "SELECT DISTINCT EVENT_ID_DJ
                        FROM EVENT
                        WHERE EVENT_DATE = :eventDate
                        AND EVENT_ID <> :eventID";
            $bdd->beginTransaction();
            $eventStmt = $bdd->prepare($eventSql);
            $eventStmt->bindParam(':eventDate', $eventDate);
            $eventStmt->bindParam(':eventID', $_POST['EVENT_ID']);
            $eventStmt->execute();
            $bdd->commit();
            if ($eventStmt->fetchColumn() > 0) {
                $eventIDs = array(); // Build an array with the non available DJ (except the one of the event being modified)
                while ($row = $eventStmt->fetch(PDO::FETCH_ASSOC)) {
                    $eventIDs[] = $row['EVENT_ID_DJ'];
                }
                $missingValues = array(); // Checking for values in SPECIALISATION_ID_DJ that are not in EVENT_ID_DJ
                foreach ($specialisationOccurrences as $specialisationID => $occurrences) {
                    if (!in_array($specialisationID, $eventIDs)) {
                        $missingValues[$specialisationID] = $occurrences;
                    }
                }

                if (!empty($missingValues)) {
                    arsort($missingValues); // Sort descending by occurrences to get the best at the beginning
                    echo "These DJs specialised in this playlist are free for the date '$eventDate'. A change of DJ is not mandatory but is recommended for the smooth running of the event.<br>";
                    echo "If you want to make a change, the DJ with the highest occurrence is the most specialised for this playlist. Here is the list of DJs (ID):<br>";

                    foreach ($missingValues as $specialisationID => $occurrences) {
                        echo "DJ : $specialisationID - Occurrences: $occurrences<br>";
                    }
                    echo "Please note that the DJ selected for this event will be taken into account.<br><br>";
                }
            }

            // update of the new playlist
            $eventId = $_POST['EVENT_ID'];
            $bdd->beginTransaction();
            $stmt = $bdd->prepare("UPDATE EVENT SET EVENT_PLAYLIST_NAME = :playlistName WHERE EVENT_ID = :eventId");
            $stmt->bindParam(':playlistName', $playlistName);
            $stmt->bindParam(':eventId', $eventId);
            $stmt->execute();
            $bdd->commit();
            echo '<span style="color: green;">The change to the playlist has been made.</span><br>';
            echo "Please wait for the page to update (15 seconds). The page will be updated when these messages disappear.<br>";
            echo '<meta http-equiv="refresh" content="15;URL=http://localhost/MENU/UPDATE_EVENT.php">';
        }
    }

    ?>
    </br>
    <?php
    echo "*If you wish to check that the selected DJ is suitable for the selected playlist, please : <br> 1 - Make all your updates <br> 2 - Resubmit the used playlist alone <br>";
    echo "<br>*If you wish to check that there are enough copies of the CDs to ensure the selected playlists on a certain date, please : <br> 1 - Make all your updates <br> 2 - Resubmit the used playlist alone <br>";
    ?>
    <br>
    <form method="post" action='../wendy.php'>
        <input type="submit" value="Retour">
    </form>
</body>

</html>