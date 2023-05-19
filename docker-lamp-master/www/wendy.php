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
    //Connection à la base de données
    
    try {
        $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
    if ($bdd == NULL)
        echo "Connection problem";
    if (isset($_POST["login"])) {
        $req = $bdd->prepare("SELECT * FROM users WHERE Login = :login");
        $req->bindValue(':login', $_POST["login"]);
        $req->execute();


        $tuple = $req->fetch();
        if ($tuple) {
            $_SESSION['login'] = $tuple["Login"];
        } else
            echo "Your login/password is incorrect<br><br>";
    }
    if (isset($_SESSION['login'])) {
        echo "<h1>Welcome " . htmlspecialchars($_SESSION['login']) . "</h1><br>";

        ?>
        <!-- Formulaire pour se déconnecter -->
        <form method="post" action="wendy.php">
            <p>
                <input type="hidden" name="disconnect" value="yes">
                <input type="submit" value="Disconnect">
            </p>
        </form>
        <!-- Formulaire pour choisir ce que l'on veut faire -->
        <h2>What do you want to do?</h2>
        <form method="post" action="SHOW/SHOW.php">
            <input type="submit" name="texte" value="SHOW"><br>
        </form>
        <br>
        <form method="post" action="MENU/UPDATE_LOCATION.php">
            <input type="submit" name="texte" value="UPDATE LOCATION"><br>
        </form>
        <br>
        <form method="post" action="MENU/UPDATE_CD.php">
            <input type="submit" name="texte" value="UPDATE CD"><br>
        </form>
        <br>
        <form method="post" action="MENU/EVENT.php">
            <input type="submit" name="texte" value="EVENT"><br>
        </form>
        <br>
        <form method="post" action="MENU/AVAILABILITY_DASHBOARD_CD.php">
            <input type="submit" name="texte" value="AVAILABILITY DASHBOARD CD"><br>
        </form>
        <br>
        <form method="post" action="MENU/UPDATE_EVENT.php">
            <input type="submit" name="texte" value="UPDATE EVENT"><br>
        </form>
        <br>
        <form method="post" action="MENU/CD_DASHBOARD.php">
            <input type="submit" name="texte" value="CD DASHBOARD"><br>
        </form>
        <br>



        <?php

    } else {
        ?>
        <!-- Formulaire pour se connecter -->
        <h1>Please enter your logs</h1>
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