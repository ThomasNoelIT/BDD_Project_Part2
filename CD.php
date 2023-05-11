<?php
$bdd = new PDO('mysql:host=db;dbname=groupXX', 'groupXX', 'secret');
$req = $bdd->query("SELECT * FROM CD");
echo "<table border=1>";
echo "<tr><th>CD_NUMBER</th><th>TITLE</th></tr>";
while ($tuple = $req->fetch()) {
    echo "<tr><td>" . $tuple['CD_NUMBER'] . "</td><td>" . $tuple['TITLE'] . "</td></tr>";
}

?>

<form method="post" action="SHOW.php">
    <input type="submit" value="RETOUR">
</form>