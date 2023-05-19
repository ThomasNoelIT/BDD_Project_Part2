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

<head>
    <title>CD Table</title>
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
    <h1>CD Table</h1>
    <?php
    try {
        $bdd = new PDO('mysql:host=db;dbname=group20', 'group20', 'motdepasse');
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }

    // Retrieving sorting attributes
    $order_by = isset($_POST['order_by']) ? $_POST['order_by'] : 'EVENT_DATE DESC';

    $attributes = array(
        'EVENT_DATE' => 'Event Date',
        'CD_NUMBER' => 'CD Number',
        'TITLE' => 'Title',
        'PRODUCER' => 'Producer',
        'YEAR' => 'Year',
        'COPIES' => 'Copies'
    );

    // Retrieving sorting attributes
    $order_by_attribute = isset($_POST['order_by_attribute']) ? $_POST['order_by_attribute'] : 'EVENT_DATE';
    $order_by_sort = isset($_POST['order_by_sort']) ? $_POST['order_by_sort'] : 'ASC';

    echo "<form method='POST' action=''>";
    echo "<label for='order_by_attribute'>Sort by attribute:</label>";
    echo "<select name='order_by_attribute' id='order_by_attribute'>";
    foreach ($attributes as $attribute => $label) {
        $selected = ($order_by_attribute == $attribute) ? 'selected' : '';
        echo "<option value='$attribute' $selected>$label</option>";
    }
    echo "</select>";

    echo "<label for='order_by_sort'>Sort order:</label>";
    echo "<select name='order_by_sort' id='order_by_sort'>";
    $selected_asc = ($order_by_sort == 'ASC') ? 'selected' : '';
    $selected_desc = ($order_by_sort == 'DESC') ? 'selected' : '';
    echo "<option value='ASC' $selected_asc>Ascending</option>";
    echo "<option value='DESC' $selected_desc>Descending</option>";
    echo "</select>";

    echo "<input type='submit' value='Sort'>";
    echo "</form>";
    $bdd->beginTransaction();
    $query = $bdd->prepare("SELECT E.EVENT_DATE, E.EVENT_PLAYLIST_NAME, CD.CD_NUMBER, CD.TITLE, CD.PRODUCER, CD.YEAR, CD.COPIES, C.CONTAINS_PLAYLIST, C.CONTAINS_CD_NUMBER, C.CONTAINS_TRACK_NUMBER, COUNT(CD.CD_NUMBER) AS NUM_CD_USED
    FROM EVENT E
    JOIN CONTAINS C ON E.EVENT_PLAYLIST_NAME = C.CONTAINS_PLAYLIST
    JOIN CD ON C.CONTAINS_CD_NUMBER = CD.CD_NUMBER
    GROUP BY E.EVENT_DATE, E.EVENT_PLAYLIST_NAME, CD.CD_NUMBER, CD.TITLE, CD.PRODUCER, CD.YEAR, CD.COPIES, C.CONTAINS_PLAYLIST, C.CONTAINS_CD_NUMBER, C.CONTAINS_TRACK_NUMBER    
    ORDER BY $order_by_attribute $order_by_sort LOCK IN SHARE MODE");

    $query->execute();
    $bdd->commit();
    $results = $query->fetchAll(PDO::FETCH_ASSOC);

    echo "<br><br>";

    if ($order_by_attribute == 'EVENT_DATE') {
        // Group the results by event date
        $groupedResults = [];
        foreach ($results as $row) {
            $eventDate = $row['EVENT_DATE'];
            if (!isset($groupedResults[$eventDate])) {
                $groupedResults[$eventDate] = [];
            }
            $groupedResults[$eventDate][] = $row;
        }

        echo "<table border='1'>";
        echo "<tr><th>Event Date</th><th>CD Number</th><th>Title</th><th>Producer</th><th>Year</th><th>Total Copies</th><th>Used</th></tr>";

        foreach ($groupedResults as $eventDate => $cds) {
            echo '<tr>';
            echo '<td rowspan="' . count($cds) . '">' . $eventDate . '</td>';

            // Display the attributes of the first CD
            $firstCD = $cds[0];
            echo '<td>' . $firstCD['CD_NUMBER'] . '</td><td>' . $firstCD['TITLE'] . '</td><td>' . $firstCD['PRODUCER'] . '</td><td>' . $firstCD['YEAR'] . '</td><td>' . $firstCD['COPIES'];
            echo '<td colspan="6">' . $firstCD['NUM_CD_USED'];
            echo '</tr>';

            // Display the attributes of the other CDs
            for ($i = 1; $i < count($cds); $i++) {
                echo '<tr>';
                if ($cds[$i]['CD_NUMBER'] != $cds[$i - 1]['CD_NUMBER']) {
                    echo '<td>' . $cds[$i]['CD_NUMBER'] . '</td><td>' . $cds[$i]['TITLE'] . '</td><td>' . $cds[$i]['PRODUCER'] . '</td><td>' . $cds[$i]['YEAR'] . '</td><td>' . $cds[$i]['COPIES'];

                    if ($cds[$i]['NUM_CD_USED'] > $cds[$i]['COPIES']) {
                        echo '<td colspan="6"><span style="color: red;">' . $cds[$i]['NUM_CD_USED'] . '</span></td>';
                    } else {
                        echo '<td colspan="6">' . $cds[$i]['NUM_CD_USED'];
                    }
                }
                echo '</tr>';
            }
        }

        echo '</table>';
    } else {
        // Group the results by CD number
        $groupedResults = [];
        foreach ($results as $row) {
            $CD_NUMBER = $row['CD_NUMBER'];
            if (!isset($groupedResults[$CD_NUMBER])) {
                $groupedResults[$CD_NUMBER] = [];
            }
            $groupedResults[$CD_NUMBER] = $row;
        }

        echo "<table border='1'>";
        echo "<tr><th>Event Date</th><th>CD Number</th><th>Title</th><th>Producer</th><th>Year</th><th>Total Copies</th><th>Used</th></tr>";

        foreach ($groupedResults as $row) {
            echo "<tr><td>" . $row['EVENT_DATE'] . "</td><td>" . $row['CD_NUMBER'] . "</td><td>" . $row['TITLE'] . "</td><td>" . $row['PRODUCER'] . "</td><td>" . $row['YEAR'] . "</td><td>" . $row['COPIES'];
            if ($row['NUM_CD_USED'] > $row['COPIES']) {
                echo '<td colspan="6"><span style="color: red;">' . $row['NUM_CD_USED'] . '</span></td>';
            } else {
                echo '<td colspan="6">' . $row['NUM_CD_USED'];
            }
            echo '</tr>';
        }

        echo '</table>';
    }
    ?>

    <br>
    <br>
    <form method="post" action='../wendy.php'>
        <input type="submit" value="Retour">
    </form>
</body>

</html>