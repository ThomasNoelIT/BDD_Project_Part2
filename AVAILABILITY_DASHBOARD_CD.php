<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tableau des cd</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: lightgray;
        }
    </style>
</head>

<body>
<?php
try {
    $bdd = new PDO('mysql:host=db;dbname=groupXX', 'groupXX', 'secret');
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

// Récupération des attributs de tri
$order_by = isset($_POST['order_by']) ? $_POST['order_by'] : 'EVENT_DATE DESC';


$attributes = array(
    'EVENT_DATE' => 'Date de l\'événement',
    'CD_NUMBER' => 'Numéro du CD',
    'TITLE' => 'Titre',
    'PRODUCER' => 'Producteur',
    'YEAR' => 'Année',
    'COPIES' => 'Copies'
);

// Récupération des attributs de tri
$order_by_attribute = isset($_POST['order_by_attribute']) ? $_POST['order_by_attribute'] : 'EVENT_DATE';
$order_by_sort = isset($_POST['order_by_sort']) ? $_POST['order_by_sort'] : 'ASC';

echo "<form method='POST' action=''>";
echo "<label for='order_by_attribute'>Trier par attribut :</label>";
echo "<select name='order_by_attribute' id='order_by_attribute'>";
foreach ($attributes as $attribute => $label) {
    $selected = ($order_by_attribute == $attribute) ? 'selected' : '';
    echo "<option value='$attribute' $selected>$label</option>";
}
echo "</select>";


echo "<label for='order_by_sort'>Ordre de tri :</label>";
echo "<select name='order_by_sort' id='order_by_sort'>";
$selected_asc = ($order_by_sort == 'ASC') ? 'selected' : '';
$selected_desc = ($order_by_sort == 'DESC') ? 'selected' : '';
echo "<option value='ASC' $selected_asc>Croissant</option>";
echo "<option value='DESC' $selected_desc>Décroissant</option>";
echo "</select>";

echo "<input type='submit' value='Trier'>";
echo "</form>";


$query = $bdd->prepare("SELECT DISTINCT EVENT.EVENT_DATE, EVENT.EVENT_PLAYLIST_NAME, CD.CD_NUMBER, CD.TITLE, CD.PRODUCER, CD.YEAR, CD.COPIES, SONG.SONG_TRACK_NUMBER, COUNT(CD.CD_NUMBER) AS NUM_CDS_USED
FROM EVENT
INNER JOIN CONTAINS ON CONTAINS.CONTAINS_PLAYLIST = EVENT.EVENT_PLAYLIST_NAME
INNER JOIN SONG ON  SONG.SONG_TRACK_NUMBER = CONTAINS.CONTAINS_TRACK_NUMBER
INNER JOIN CD ON CD.CD_NUMBER = CONTAINS.CONTAINS_CD_NUMBER
GROUP BY EVENT.EVENT_DATE, EVENT.EVENT_PLAYLIST_NAME, CD.CD_NUMBER, CD.TITLE, CD.PRODUCER, CD.YEAR, CD.COPIES, SONG.SONG_TRACK_NUMBER
ORDER BY $order_by_attribute $order_by_sort");

$query->execute();
$results = $query->fetchAll(PDO::FETCH_ASSOC);














echo "<br><br>";

// Grouper les résultats par date d'événement
$groupedResults = [];
foreach ($results as $row) {
    $eventDate = $row['EVENT_DATE'];
    if (!isset($groupedResults[$eventDate])) {
        $groupedResults[$eventDate] = [];
    }
    $groupedResults[$eventDate][] = $row;
}

foreach ($groupedResults as $eventDate => $cds) {
    $usedCDs[$eventDate] = [];
    
    foreach ($cds as $cd) {
        $cdNumber = $cd['CD_NUMBER'];
        
        if (!isset($usedCDs[$eventDate][$cdNumber])) {
            $usedCDs[$eventDate][$cdNumber] = 0;
        }
        
        $usedCDs[$eventDate][$cdNumber]++;
    }
}

//print('<pre>' . print_r($usedCDs, true) . '</pre>');

echo "</form>";
echo "<table border='1'>";
echo "<tr><th>Date d'événement</th><th>CD_NUMBER</th><th>Titre</th><th>Producteur</th><th>Année</th><th>Nombre de copies totale</th><th>Utilisé</th></tr>";


foreach ($groupedResults as $eventDate => $cds) {
    echo '<tr>';
    echo '<td rowspan="' . count($cds) . '">' . $eventDate . '</td>';

    // Afficher les caractéristiques du premier CD
    $firstCD = $cds[0];
    echo '<td>' . $firstCD['CD_NUMBER'] . '</td><td>' . $firstCD['TITLE'] . '</td><td>' . $firstCD['PRODUCER'] . '</td><td>' . $firstCD['YEAR'] . '</td><td>' . $firstCD['COPIES'];
    // echo '<td colspan="6">' . $cds['NUM_CDS_USED'];
    echo '<td colspan="6">' . $usedCDs[$eventDate][$firstCD['CD_NUMBER']]/$firstCD['COPIES'];
    echo '</tr>';

    // Afficher les caractéristiques des autres CDs
    for ($i = 1; $i < count($cds); $i++) {
        echo '<tr>';
        if($cds[$i]['CD_NUMBER'] != $cds[$i-1]['CD_NUMBER']){
            //echo '<tr>';
            echo '<td>' . $cds[$i]['CD_NUMBER'] . '</td><td>' . $cds[$i]['TITLE'] . '</td><td>' . $cds[$i]['PRODUCER'] . '</td><td>' . $cds[$i]['YEAR'] . '</td><td>' . $cds[$i]['COPIES'];
            // echo '<td colspan="6">' . $cds[$i]['NUM_CDS_USED'];
            echo '<td colspan="6">' . $usedCDs[$eventDate][$cds[$i]['CD_NUMBER']]/$firstCD['COPIES'];
            //echo '</tr>';
        }
        echo '</tr>';
    }
}


echo '</table>';

?>



    <br>
    <br>
    <form method="post" action="../MENU.php">
        <input type="submit" value="RETOUR">
    </form>
</body>

</html>
