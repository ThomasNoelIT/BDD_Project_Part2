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
<?php

//Choix de la table qui emmène à la page de recherche
?>
<h2>What do you want to see?</h2>
<form method="post" action="SHOW_CLIENT.php">
    <input type="submit" name="texte" value="CLIENT"><br>
</form>
<br>
<form method="post" action="SHOW_EVENT.php">
    <input type="submit" name="texte" value="EVENT"><br>
</form>
<br>
<form method="post" action="SHOW_CD.php">
    <input type="submit" name="texte" value="CD"><br>
</form>
<br>
<form method="post" action="SHOW_SONG.php">
    <input type="submit" name="texte" value="SONG"><br>
</form>
<br>
<form method="post" action="SHOW_LOCATION.php">
    <input type="submit" name="texte" value="LOCATION"><br>
</form>
<br>
<form method="post" action="SHOW_EMPLOYEE.php">
    <input type="submit" name="texte" value="EMPLOYEE"><br>
</form>
<br>
<br>
<form method="post" action='../wendy.php'>
    <input type="submit" value="BACK TO MAIN MENU">
</form>
<br>

</html>