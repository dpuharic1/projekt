<?php
$page_title = 'franceinfo';
include 'connect.php';
include 'zaglavlje.php';

$kategorije = array('vijesti' => 'Vijesti', 'sport' => 'Sport');
$query = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija=? ORDER BY id DESC LIMIT 5";
$stmt = mysqli_stmt_init($dbc);

foreach ($kategorije as $kljuc => $naziv) {
    echo '<section class="rubrika">';
    echo '<h2>' . $naziv . '</h2>';

    $result = false;
    if (mysqli_stmt_prepare($stmt, $query)) {
        mysqli_stmt_bind_param($stmt, 's', $kljuc);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="kartice">';
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<article class="kartica">';
            echo '<a href="clanak.php?id=' . $row['id'] . '">';
            if ($row['slika'] != '') {
                echo '<img src="img/' . $row['slika'] . '" alt="' . htmlspecialchars($row['naslov']) . '">';
            } else {
                echo '<div class="placeholder">nema slike</div>';
            }
            echo '</a>';
            echo '<h3><a href="clanak.php?id=' . $row['id'] . '">' . htmlspecialchars($row['naslov'], ENT_NOQUOTES) . '</a></h3>';
            echo '</article>';
        }
        echo '</div>';
    } else {
        echo '<p class="prazno">Nema vijesti u ovoj kategoriji.</p>';
    }

    echo '</section>';
}

mysqli_close($dbc);
include 'podnozje.php';
