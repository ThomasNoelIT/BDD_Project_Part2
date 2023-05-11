<?php
session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>
    <?php
    //Retirer les variables de session si on s'est déconnectés
    if (isset($_POST['disconnect'])) {
        session_unset();
    }
    $bdd = new PDO('mysql:host=db;dbname=groupXX','groupXX', 'secret');
    if ($bdd == NULL)
        echo "Problème de connection";
    if (isset($_POST["login"])) {
        $req = $bdd->query("SELECT * FROM users WHERE Login = '" . $_POST["login"] . "' AND Pass = '" . $_POST["pass"] . "' ");
        $tuple = $req->fetch();
        if ($tuple) {
            $_SESSION['login'] = $tuple["Login"];
        } else
            echo "Votre login/mot de passe est incorrect<br><br>";
    }
    if (isset($_SESSION['login'])) {
        echo "<h1>Bienvenue " . $_SESSION['login'] . "</h1><br>";


        ?>

        <!-- Formulaire pour se déconnecter -->
        <form method="post" action="wendy.php">
            <p>
                <input type="hidden" name="disconnect" value="yes">
                <input type="submit" value="Deconnection">
            </p>
        </form>
        <!-- Formulaire pour choisir ce que l'on veut faire -->
        <h2>Que voulez vous faire?</h2>
        <form method="post" action="MENU/SHOW.php">
            <input type="submit" name="texte" value="SHOW"><br>
        </form>
        <br>
        <form method="post" action="MENU/EVENT.php">
            <input type="submit" name="texte" value="EVENT"><br>
        </form>
        <br>
        <form method="post" action="MENU/UPDATE_LOCATION.php">
            <input type="submit" name="texte" value="UPDATE_LOCATION"><br>
        </form>
        <br>
        <form method="post" action="MENU/UPDATE_EVENT.php">
            <input type="submit" name="texte" value="UPDATE_EVENT"><br>
        </form>
        <br>
        <form method="post" action="MENU/UPDATE_CD.php">
            <input type="submit" name="texte" value="UPDATE_CD"><br>
        </form>
        <br>
        <form method="post" action="MENU/CD_DASHBOARD.php">
            <input type="submit" name="texte" value="CD_DASHBOARD"><br>
        </form>
        <br>
        <form method="post" action="wendy.php">
            <?php
            if (isset($_POST['texte']) && $_POST['texte'] != "" && $_POST['texte'] != "RETOUR")
                echo "Vous avez choisi : " . $_POST['texte'] . "<br>";

    } else {
        ?>
            <!-- Formulaire pour se connecter -->
            <h1>Veuillez entrer vos identifiants</h1>
            <form method="post" action="wendy.php">
                <p>
                    <input type="text" name="login" required>
                    <input type="password" name="pass" required>
                    <input type="submit" value="Envoyer">
                </p>
            </form>
            <?php
    }
    ?>
</body>

</html>