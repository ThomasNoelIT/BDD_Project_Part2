<?php
$bdd = new PDO('mysql:host=db;dbname=groupXX', 'groupXX', 'secret');
$req = $bdd->query("SELECT * FROM CLIENT");
echo "<table border=1>";
echo "<tr><th>CLIENT_ID</th><th>CLIENT_NAME</th></tr>";
while ($tuple = $req->fetch()) {
    echo "<tr><td>" . $tuple['CLIENT_ID'] . "</td><td>" . $tuple['CLIENT_NAME'] . "</td></tr>";
}

?>

<form method="post" action="SHOW.php">
    <input type="submit" value="RETOUR">
</form>