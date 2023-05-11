<?php
$bdd = new PDO('mysql:host=db;dbname=groupXX', 'groupXX', 'secret');
$req = $bdd->query("SELECT * FROM SONG");
echo "<table border=1>";
echo "<tr><th>SONG_ID</th><th>TITLE</th></tr>";
while ($tuple = $req->fetch()) {
    echo "<tr><td>" . $tuple['SONG_ID'] . "</td><td>" . $tuple['TITLE'] . "</td></tr>";
}

?>
<br>
<form method="post" action="SHOW.php">
    <input type="submit" value="RETOUR">
</form>