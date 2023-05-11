<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>LOCATION UPDATE</title>
</head>

<body>
    <h1>LOCATION UPDATE</h1>
    <?php
    $bdd = new PDO('mysql:host=db;dbname=groupXX','groupXX', 'secret');
    $req = $bdd->query("SELECT * FROM LOCATION");
    $sure;
    ?>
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
        echo "<form method='post' action='UPDATE_LOCATION.php'>";
        echo "<select name='LOCATION_ID'>";
        while ($tuple = $req->fetch()) {
            echo "<option value='" . $tuple['LOCATION_ID'] . "'>" . $tuple['LOCATION_STREET'] . "</option>";
        }
        echo "</select>";
        echo "<input type='text' name='LOCATION_STREET' placeholder='Rue'>";
        echo "<input type=='text' name='LOCATION_CITY' placeholder='Ville'>";
        echo "<input type='text' name='LOCATION_ZIPCODE' placeholder='Code postal'>";
        echo "<input type='text' name='LOCATION_COUNTRY' placeholder='Pays'>";
        echo "<input type='text' name='LOCATION_COMMENT' placeholder='Commentaire'>";
        echo "<input type='submit' value='Soumettre'>";
        echo "</form>";
    }
    // Ajout d'un lieu
    else if (isset($_POST['liste']) && ($_POST['liste'] == 2)) {
        echo "<form method='post' action='UPDATE_LOCATION.php'>";
        echo "<input type='text' name='LOCATION_STREET' placeholder='Rue'>";
        echo "<input type=='text' name='LOCATION_CITY' placeholder='Ville'>";
        echo "<input type='text' name='LOCATION_ZIPCODE' placeholder='Code postal'>";
        echo "<input type='text' name='LOCATION_COUNTRY' placeholder='Pays'>";
        echo "<input type='text' name='LOCATION_COMMENT' placeholder='Commentaire'>";
        echo "<input type='submit' value='Soumettre'>";
        echo "</form>";
    }

    //suppression d'un lieu
    // attention il faut vérifier si le lieu est réservé avant de le supprimer
    else if (isset($_POST['liste']) && ($_POST['liste'] == 3)) {
        $_SESSION['liste'] = $_POST['liste'];
        ?>
                <form method="post" action="UPDATE_LOCATION.php">
                    <label for="LOCATION_ID">Choisir un lieu :</label>
                    </br>
                    <select name="LOCATION_ID">
                    <?php
                    while ($tuple = $req->fetch()) {
                        echo "<option value='" . $tuple['LOCATION_ID'] . "'>" . $tuple['LOCATION_STREET'] . "</option>";
                    }
                    ?>
                    </select>
                    <input type="submit" value="Supprimer">
                </form>
        <?php
    }

    //suppression du lieu dans la base de données
    if (isset($_POST['LOCATION_ID']) && ($_SESSION['liste'] == 3)) {
        //vérifier si le lieu est réservé
        $req = $bdd->query("SELECT * FROM RESERVATION WHERE LOCATION_ID = " . $_POST['LOCATION_ID']);
        $count = $req->rowCount();
        if ($count > 0) {
            echo "Le lieu est réservé, vous ne pouvez pas le supprimer";
        } else {
            $req = $bdd->query("DELETE FROM LOCATION WHERE LOCATION_ID = " . $_POST['LOCATION_ID']);
            echo "La suppression a été effectuée";
        }
        echo "La suppression a été effectuée";
    }



    // Insert du lieu dans la base de données
    if (isset($_POST['LOCATION_STREET']) && ($_POST['LOCATION_STREET'] != "") && ($_POST['LOCATION_CITY'] != "") && ($_POST['LOCATION_ZIPCODE'] != "") && ($_POST['LOCATION_COUNTRY'] != "")) {
        while ($tuple = $req->fetch()) {
            $last_id = $tuple['LOCATION_ID'];
        }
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
    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_STREET'] != "")) {
        $req = $bdd->query("UPDATE LOCATION SET LOCATION_STREET = '" . $_POST['LOCATION_STREET'] . "' WHERE LOCATION_ID = "
            . $_POST['LOCATION_ID']);
        echo "La modification de la rue a été effectuée";
        ?>
        <br>
        <?php
    }

    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_CITY'] != "")) {
        $req = $bdd->query("UPDATE LOCATION SET LOCATION_CITY = '" . $_POST['LOCATION_CITY'] . "' WHERE LOCATION_ID = "
            . $_POST['LOCATION_ID']);
        echo "La modification de la ville a été effectuée";
        ?>
        <br>
        <?php
    }

    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_ZIPCODE'] != "")) {
        $req = $bdd->query("UPDATE LOCATION SET LOCATION_ZIPCODE = '" . $_POST['LOCATION_ZIPCODE'] . "' WHERE LOCATION_ID = "
            . $_POST['LOCATION_ID']);
        echo "La modification du code postal a été effectuée";
        ?>
        <br>
        <?php
    }

    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_COUNTRY'] != "")) {
        $req = $bdd->query("UPDATE LOCATION SET LOCATION_COUNTRY = '" . $_POST['LOCATION_COUNTRY'] . "' WHERE LOCATION_ID = "
            . $_POST['LOCATION_ID']);
        echo "La modification du pays a été effectuée";
        ?>
        <br>
        <?php
    }

    if (isset($_POST['LOCATION_ID']) && ($_POST['LOCATION_COMMENT'] != "")) {
        $req = $bdd->query("UPDATE LOCATION SET LOCATION_COMMENT = '" . $_POST['LOCATION_COMMENT'] . "' WHERE LOCATION_ID = "
            . $_POST['LOCATION_ID']);

        echo "La modification du commentaire a été effectuée";
    }
    ?>

    <br>
    <br>

    <form method="post" action='../wendy.php'>
        <input type="submit" value="Retour">
    </form>


</body>

</html>