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
    $bdd = new PDO('mysql:host=db;dbname=groupXX', 'groupXX', 'secret');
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
        if (isset($_POST['texte'])) {
            if ($_POST['texte'] == "departements") {
                ?>
                <?php
                /*$req contient les tuples de la requête*/
                $req = $bdd->query('SELECT * FROM department');
                /*On affiche tous les résultats de la requête*/
                echo "<table border=1>";
                echo "<tr><th>DNO</th><th>DNAME</th></tr>";
                while ($tuple = $req->fetch()) {
                    echo "<tr><td>" . $tuple['DNO'] . "</td><td>" . $tuple['DNAME'] . "</td></tr>";
                }
                ?>

                <?php
            } else if ($_POST['texte'] == "employes") {
                $req = $bdd->query("SELECT * FROM EMPLOYEE");
                /*On affiche tous les résultats de la requête*/
                echo "<table border=1>";
                echo "<tr><th>EMP_ID</th><th>FIRST_NAME</th></tr>";
                while ($tuple = $req->fetch()) {
                    echo "<tr><td>" . $tuple['EMP_ID'] . "</td><td>" . $tuple['FIRST_NAME'] . "</td></tr>";
                }
            } elseif ($_POST['texte'] == "CD") {
                $req = $bdd->query("SELECT * FROM CD");
                /*On affiche tous les résultats de la requête*/
                echo "<table border=1>";
                echo "<tr><th>CD_ID</th><th>TITLE</th></tr>";
                while ($tuple = $req->fetch()) {
                    echo "<tr><td>" . $tuple['CD_NUMBER'] . "</td><td>" . $tuple['TITLE'] . "</td></tr>";
                }
            }
        }
        ?>

        <!-- Formulaire pour se déconnecter -->
        <form method="post" action="wendy.php">
            <p>
                <input type="hidden" name="disconnect" value="yes">
                <input type="submit" value="Deconnection">
            </p>
        </form>
        <!-- Formulaire pour choisir ce que l'on veut voir -->
        <h2>Que voulez vous voir?</h2>
        <form method="post" action="wendy.php">
            <p>
                <input type="submit" name="texte" value="CD"><br>
                <input type="submit" name="texte" value="departements"><br>
                <input type="submit" name="texte" value="employes"><br>
            </p>
            <?php
            if (isset($_POST['texte']))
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