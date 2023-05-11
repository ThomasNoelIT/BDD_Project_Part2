<?php
$bdd = new PDO('mysql:host=db;dbname=groupXX', 'groupXX', 'secret');
$req = $bdd->query("SELECT * FROM LOCATION");
echo "<table border=1>";
echo "<tr><th>LOCATION_ID</th><th>LOCATION_STREET</th></tr>";
while ($tuple = $req->fetch()) {
    echo "<tr><td>" . $tuple['LOCATION_ID'] . "</td><td>" . $tuple['LOCATION_STREET'] . "</td></tr>";
}

?>

<form method="post" action="SHOW.php">
    <input type="submit" value="RETOUR">
</form>