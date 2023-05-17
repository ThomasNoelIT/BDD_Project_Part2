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
    $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'chathub');
    //Affichage des lieux
    $req = $bdd->query("SELECT * FROM LOCATION");
    echo "<table>";
    echo "<tr><th>LOCATION_ID</th><th>LOCATION_STREET</th><th>LOCATION_CITY</th><th>LOCATION_ZIPCODE</th><th>LOCATION_COUNTRY</th><th>LOCATION_COMMENT</th></tr>";
    while ($tuple = $req->fetch()) {
        echo "<tr><td>" . $tuple['LOCATION_ID'] . "</td><td>" . $tuple['LOCATION_STREET'] . "</td><td>" . $tuple['LOCATION_CITY'] . "</td><td>" . $tuple['LOCATION_ZIPCODE'] . "</td><td>" . $tuple['LOCATION_COUNTRY'] . "</td><td>" . $tuple['LOCATION_COMMENT'] . "</td></tr>";
    }
    echo "</table>";
    ?>
    <h2>Que voulez vous faire?</h2>
    <form method="post" action="UPDATE_LOCATION.php">
        <select name="liste">
            <option value="0">Choisir une action</option>
            <option value="1">Modification d'un lieu</option>
            <option value="2">Ajout d'un lieu</option>
            <option value="3">Suppression d'un lieu</option>
        </select>
        <input type="submit" value="Soumettre">
    </form>
    <?php
    // Modification d'un lieu
    if (isset($_POST['liste']) && ($_POST['liste'] == 1)) {
        $_SESSION['liste'] = $_POST['liste'];
        echo "<form method='post' action='UPDATE_LOCATION.php'>";
        echo "<select name='LOCATION_ID'>";
        echo "<option value=0>Choisir un lieu</option>";
        $req = $bdd->query("SELECT * FROM LOCATION");
        while ($tuple = $req->fetch()) {
            echo "<option value='" . $tuple['LOCATION_ID'] . "'>" . $tuple['LOCATION_STREET'] .
                "/" . $tuple['LOCATION_CITY'] . "/" . $tuple['LOCATION_ZIPCODE'] .
                "/" . $tuple['LOCATION_COUNTRY'] . "/" . $tuple['LOCATION_COMMENT']
                . "</option>";
        }
        ?>
        </select>
        <input type="text" name="LOCATION_STREET" placeholder="Rue">
        <input type="text" name="LOCATION_CITY" placeholder="Ville">
        <input type="text" name="LOCATION_ZIPCODE" placeholder="Code postal">
        <input type="text" name="LOCATION_COUNTRY" placeholder="Pays">
        <input type="text" name="LOCATION_COMMENT" placeholder="Commentaire">
        <input type="submit" value="Modifier">
        </form>

        <?php
    }
    // Ajout d'un lieu
    else if (isset($_POST['liste']) && ($_POST['liste'] == 2)) {
        $_SESSION['liste'] = $_POST['liste'];
        ?>
            <h2>Ajouter un lieu</h2>
            <form method="post" action="UPDATE_LOCATION.php">
                <input type="text" name="LOCATION_STREET" placeholder="Rue">
                <input type="text" name="LOCATION_CITY" placeholder="Ville">
                <input type="text" name="LOCATION_ZIPCODE" placeholder="Code postal">
                <input type="text" name="LOCATION_COUNTRY" placeholder="Pays">
                <input type="text" name="LOCATION_COMMENT" placeholder="Commentaire*">
                <input type="submit" value="Ajouter">
            </form>
            <h3>*Le commentaire est facultatif</h3>
        <?php

    }

    //suppression d'un lieu
    // attention il faut vérifier si le lieu est réservé avant de le supprimer
    else if (isset($_POST['liste']) && ($_POST['liste'] == 3)) {
        $_SESSION['liste'] = $_POST['liste'];
        $req = $bdd->query("SELECT * FROM LOCATION");
        ?>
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
        $req = $bdd->query("SELECT LOCATION_ID FROM LOCATION ORDER BY LOCATION_ID DESC LIMIT 1");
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
        $req = $bdd->prepare("UPDATE LOCATION SET LOCATION_STREET = ? WHERE LOCATION_ID = ?");
        if ($req->execute([$_POST['LOCATION_STREET'], $_POST['LOCATION_ID']])) {
            echo "La modification de la rue a été effectuée";
        } else {
            echo "Une erreur est survenue lors de la modification de la rue";
        }
        ?>
        <br>
        <?php
    }


    if (isset($_POST['LOCATION_ID'], $_POST['LOCATION_CITY']) && !empty($_POST['LOCATION_CITY'])) {
        $req = $bdd->prepare("UPDATE LOCATION SET LOCATION_CITY = ? WHERE LOCATION_ID = ?");
        if ($req->execute([$_POST['LOCATION_CITY'], $_POST['LOCATION_ID']])) {
            echo "La modification de la ville a été effectuée";
        } else {
            echo "Une erreur est survenue lors de la modification de la ville";
        }
        ?>
        <br>
        <?php
    }


    if (isset($_POST['LOCATION_ID'], $_POST['LOCATION_ZIPCODE']) && !empty($_POST['LOCATION_ZIPCODE'])) {
        $req = $bdd->prepare("UPDATE LOCATION SET LOCATION_ZIPCODE = ? WHERE LOCATION_ID = ?");
        if ($req->execute(array($_POST['LOCATION_ZIPCODE'], $_POST['LOCATION_ID']))) {
            echo "La modification du code postal a été effectuée";
        } else {
            echo "Une erreur est survenue lors de la modification du code postal";
        }
        ?>
        <br>
        <?php
    }

    if (!empty($_POST['LOCATION_ID']) && !empty($_POST['LOCATION_COUNTRY'])) {
        $stmt = $bdd->prepare("UPDATE LOCATION SET LOCATION_COUNTRY = ? WHERE LOCATION_ID = ?");
        if ($stmt->execute([$_POST['LOCATION_COUNTRY'], $_POST['LOCATION_ID']])) {
            echo "La modification du pays a été effectuée";
        } else {
            echo "Une erreur est survenue lors de la modification du pays";
        }
        echo "<br>";
    }



    if (!empty($_POST['LOCATION_ID']) && !empty($_POST['LOCATION_COMMENT'])) {
        $stmt = $bdd->prepare("UPDATE LOCATION SET LOCATION_COMMENT = ? WHERE LOCATION_ID = ?");
        if ($stmt->execute([$_POST['LOCATION_COMMENT'], $_POST['LOCATION_ID']])) {
            echo "La modification du commentaire a été effectuée";
        } else {
            echo "Une erreur est survenue lors de la modification du commentaire";
        }
    }
    unset($SESSION['liste']);

    ?>

    <br>
    <br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Retour">
    </form>


</body>

</html>