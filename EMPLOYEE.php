<?php
$bdd = new PDO('mysql:host=db;dbname=groupXX', 'groupXX', 'secret');
$req = $bdd->query("SELECT * FROM EMPLOYEE");
echo "<table border=1>";
echo "<tr><th>EMP_ID</th><th>FIRST_NAME</th></tr>";
while ($tuple = $req->fetch()) {
    echo "<tr><td>" . $tuple['EMP_ID'] . "</td><td>" . $tuple['FIRST_NAME'] . "</td></tr>";
}

?>

<form method="post" action="SHOW.php">
    <input type="submit" value="RETOUR">
</form>