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
    <title>LOCATION UPDATE</title>
</head>

<body>
    <h1>LOCATION UPDATE</h1>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');
    //Affichage des lieux
    $bdd->beginTransaction();
    $req = $bdd->query("SELECT * FROM LOCATION LOCK IN SHARE MODE");
    $bdd->commit();
    echo "<head>";
    echo "<title>Table of Locations</title>";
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
    echo "</head>";

    echo "<table>";
    echo "<h2>Table of Locations</h2>";
    echo "<tr><th>LOCATION_ID</th><th>LOCATION_STREET</th><th>LOCATION_CITY</th><th>LOCATION_ZIPCODE</th><th>LOCATION_COUNTRY</th><th>LOCATION_COMMENT</th></tr>";
    while ($tuple = $req->fetch()) {
        echo "<tr>";
        echo "<td>" . $tuple['LOCATION_ID'] . "</td>";
        echo "<td>" . $tuple['LOCATION_STREET'] . "</td>";
        echo "<td>" . $tuple['LOCATION_CITY'] . "</td>";
        echo "<td>" . $tuple['LOCATION_ZIPCODE'] . "</td>";
        echo "<td>" . $tuple['LOCATION_COUNTRY'] . "</td>";
        echo "<td>" . $tuple['LOCATION_COMMENT'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";


    ?>
    <h2>What do you want to do?</h2>
    <form method="post" action="UPDATE_LOCATION.php">
        <select name="liste">
            <option value="0">Choose an action</option>
            <option value="1">Editing a location</option>
            <option value="2">Adding a location</option>
            <option value="3">Deleting a place</option>
        </select>
        <input type="submit" value="Submit">
    </form>
    <?php
    // Modification d'un lieu
    if (isset($_POST['liste']) && ($_POST['liste'] == 1)) {
        ?>
        <h2>Editing a location</h2>
        <?php
        $_SESSION['liste'] = $_POST['liste'];
        echo "<form method='post' action='UPDATE_LOCATION.php'>";
        echo "<select name='LOCATION_ID'>";
        echo "<option value=0>Choose a location</option>";
        $bdd->beginTransaction();
        $req = $bdd->query("SELECT * FROM LOCATION LOCK IN SHARE MODE");
        $bdd->commit();
        while ($tuple = $req->fetch()) {
            echo "<option value='" . $tuple['LOCATION_ID'] . "'>" . $tuple['LOCATION_STREET'] .
                " / " . $tuple['LOCATION_CITY'] . " / " . $tuple['LOCATION_ZIPCODE'] .
                " / " . $tuple['LOCATION_COUNTRY'] . " / " . $tuple['LOCATION_COMMENT']
                . "</option>";
        }
        ?>
        </select>
        <input type="text" name="LOCATION_STREET" placeholder="Street">
        <input type="text" name="LOCATION_CITY" placeholder="City">
        <input type="text" name="LOCATION_ZIPCODE" placeholder="Zipcode">
        <input type="text" name="LOCATION_COUNTRY" placeholder="Country">
        <input type="text" name="LOCATION_COMMENT" placeholder="Comment*">
        <input type="submit" value="Edit">
        </form>
        <h3>*The comment is optional, if you want to remove it please put a space.</h3>

        <?php
    }
    // Ajout d'un lieu
    else if (isset($_POST['liste']) && ($_POST['liste'] == 2)) {
        $_SESSION['liste'] = $_POST['liste'];
        ?>
            <h2>Adding a location</h2>
            <form method="post" action="UPDATE_LOCATION.php">
                <input type="text" name="LOCATION_STREET" placeholder="Street">
                <input type="text" name="LOCATION_CITY" placeholder="City">
                <input type="text" name="LOCATION_ZIPCODE" placeholder="Zipcode">
                <input type="text" name="LOCATION_COUNTRY" placeholder="Country">
                <input type="text" name="LOCATION_COMMENT" placeholder="Comment*">
                <input type="submit" value="Add">
            </form>
            <h3>*The comment is optional</h3>
        <?php

    }

    //suppression d'un lieu
    // attention il faut vérifier si le lieu est réservé avant de le supprimer
    else if (isset($_POST['liste']) && ($_POST['liste'] == 3)) {

        $_SESSION['liste'] = $_POST['liste'];
        $bdd->beginTransaction();
        $req = $bdd->query("SELECT * FROM LOCATION LOCK IN SHARE MODE");
        $bdd->commit();
        ?>
                <h2>Deleting a place</h2>
                <form method="post" action="UPDATE_LOCATION.php">
                    <label for="LOCATION_ID">Choisir un lieu :</label>
                    </br>
                    <select name="LOCATION_ID">
                    <?php
                    while ($tuple = $req->fetch()) {
                        echo "<option value='" . $tuple['LOCATION_ID'] . "'>" . $tuple['LOCATION_STREET'] .
                            "/" . $tuple['LOCATION_CITY'] . "/" . $tuple['LOCATION_ZIPCODE'] .
                            "/" . $tuple['LOCATION_COUNTRY'] . "/" . $tuple['LOCATION_COMMENT']
                            . "</option>";
                    }
                    ?>
                    </select>
                    <input type="submit" value="Supprimer">
                </form>
        <?php
    }

    //suppression du lieu dans la base de données
    if (isset($_POST['LOCATION_ID']) && ($_SESSION['liste'] == 3)) {
        $location_id = intval($_POST['LOCATION_ID']);

        // Verify that the location ID is valid
        $req = $bdd->prepare("SELECT * FROM LOCATION WHERE LOCATION_ID = :location_id");
        $req->bindParam(':location_id', $location_id, PDO::PARAM_INT);
        $req->execute();

        if ($req->rowCount() === 0) {
            echo "Invalid location ID";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
            exit();
        }

        // Check if the location is reserved
        $req = $bdd->prepare("SELECT * FROM EVENT WHERE EVENT_ID_LOCATION = :location_id");
        $req->bindParam(':location_id', $location_id, PDO::PARAM_INT);
        $req->execute();

        if ($req->rowCount() > 0) {
            echo "The location is reserved, you cannot delete it";
            echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
            exit();
        }

        // Delete the location
        $req = $bdd->prepare("DELETE FROM LOCATION WHERE LOCATION_ID = :location_id");
        $req->bindParam(':location_id', $location_id, PDO::PARAM_INT);
        $req->execute();
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
        echo "The location has been deleted";
    }




    // Insert du lieu dans la base de données
    if (isset($_POST['LOCATION_STREET']) && ($_POST['LOCATION_STREET'] != "") && ($_POST['LOCATION_CITY'] != "") && ($_POST['LOCATION_ZIPCODE'] != "") && ($_POST['LOCATION_COUNTRY'] != "")) {
        $bdd->beginTransaction();
        $req = $bdd->query("SELECT LOCATION_ID FROM LOCATION ORDER BY LOCATION_ID DESC LIMIT 1 FOR UPDATE");
        $bdd->commit();
        $last_id = $req->fetch()['LOCATION_ID'];
        $id = $last_id + 1;
        $street = $_POST['LOCATION_STREET'];
        $city = $_POST['LOCATION_CITY'];
        $zipcode = $_POST['LOCATION_ZIPCODE'];
        $country = $_POST['LOCATION_COUNTRY'];
        $comment = $_POST['LOCATION_COMMENT'];
        $sql = "INSERT INTO LOCATION(LOCATION_ID, LOCATION_STREET, LOCATION_CITY, LOCATION_ZIPCODE, LOCATION_COUNTRY, LOCATION_COMMENT) 
            VALUES (:id, :street, :city, :zipcode, :country, :comment)";
        $res = $bdd->prepare($sql);
        $exec = $res->execute(
            array(
                'id' => $id,
                'street' => $street,
                'city' => $city,
                'zipcode' => $zipcode,
                'country' => $country,
                'comment' => $comment
            )
        );
        if ($exec) {
            echo "L'insertion a été effectuée";
        } else {
            echo "L'insertion n'a pas été effectuée";
        }
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
    } elseif (isset($_POST['LOCATION_STREET']) && ($_POST['LOCATION_STREET'] == "") && ($_POST['liste'] == 2)) {
        echo "Veuillez remplir le champ rue";
    } elseif (isset($_POST['LOCATION_CITY']) && ($_POST['LOCATION_CITY'] == "") && ($_POST['liste'] == 2)) {
        echo "Veuillez remplir le champ ville";
    } elseif (isset($_POST['LOCATION_ZIPCODE']) && ($_POST['LOCATION_ZIPCODE'] == "") && ($_POST['liste'] == 2)) {
        echo "Veuillez remplir le champ code postal";
    } elseif (isset($_POST['LOCATION_COUNTRY']) && ($_POST['LOCATION_COUNTRY'] == "") && ($_POST['liste'] == 2)) {
        echo "Veuillez remplir le champ pays";
    }


    //Application des modifications
    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_ID'] == 0)) {
        echo "Veuillez sélectionner un identifiant avant toute modification.<br>";
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">'; // terminer le script pour éviter d'autres affichages indésirables
    }

    if (isset($_POST['LOCATION_ID'], $_POST['LOCATION_STREET']) && !empty($_POST['LOCATION_STREET'])) {
        $bdd->beginTransaction();
        $req = $bdd->prepare("UPDATE LOCATION SET LOCATION_STREET = ? WHERE LOCATION_ID = ?");

        if ($req->execute([$_POST['LOCATION_STREET'], $_POST['LOCATION_ID']])) {
            echo "La modification de la rue a été effectuée";
            $bdd->commit();
        } else {
            echo "Une erreur est survenue lors de la modification de la rue";
            $bdd->rollback();
        }
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
        ?>
        <br>
        <?php
    }


    if (isset($_POST['LOCATION_ID'], $_POST['LOCATION_CITY']) && !empty($_POST['LOCATION_CITY'])) {

        $bdd->beginTransaction();
        $req = $bdd->prepare("UPDATE LOCATION SET LOCATION_CITY = ? WHERE LOCATION_ID = ?");
        if ($req->execute([$_POST['LOCATION_CITY'], $_POST['LOCATION_ID']])) {
            echo "La modification de la ville a été effectuée";
            $bdd->commit();
        } else {
            echo "Une erreur est survenue lors de la modification de la ville";
            $bdd->rollback();
        }
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
        ?>
        <br>
        <?php
    }


    if (isset($_POST['LOCATION_ID'], $_POST['LOCATION_ZIPCODE']) && !empty($_POST['LOCATION_ZIPCODE'])) {
        $bdd->beginTransaction();
        $req = $bdd->prepare("UPDATE LOCATION SET LOCATION_ZIPCODE = ? WHERE LOCATION_ID = ?");
        if ($req->execute(array($_POST['LOCATION_ZIPCODE'], $_POST['LOCATION_ID']))) {
            $bdd->commit();
            echo "La modification du code postal a été effectuée";
        } else {
            $bdd->rollback();
            echo "Une erreur est survenue lors de la modification du code postal";
        }
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
        ?>
        <br>
        <?php
    }

    if (!empty($_POST['LOCATION_ID']) && !empty($_POST['LOCATION_COUNTRY'])) {
        $bdd->beginTransaction();
        $stmt = $bdd->prepare("UPDATE LOCATION SET LOCATION_COUNTRY = ? WHERE LOCATION_ID = ?");
        if ($stmt->execute([$_POST['LOCATION_COUNTRY'], $_POST['LOCATION_ID']])) {
            $bdd->commit();
            echo "La modification du pays a été effectuée";
        } else {
            $bdd->rollback();
            echo "Une erreur est survenue lors de la modification du pays";
        }
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
        echo "<br>";
    }



    if (!empty($_POST['LOCATION_ID']) && !empty($_POST['LOCATION_COMMENT'])) {
        $bdd->beginTransaction();
        $stmt = $bdd->prepare("UPDATE LOCATION SET LOCATION_COMMENT = ? WHERE LOCATION_ID = ?");
        if ($stmt->execute([$_POST['LOCATION_COMMENT'], $_POST['LOCATION_ID']])) {
            $bdd->commit();
            echo "La modification du commentaire a été effectuée";
        } else {
            $bdd->rollback();
            echo "Une erreur est survenue lors de la modification du commentaire";
        }
        echo '<meta http-equiv="refresh" content="3;URL=http://localhost/MENU/UPDATE_LOCATION.php">';
    }

    unset($SESSION['liste']);

    ?>

    <br>
    <br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Back">
    </form>


</body>

</html>