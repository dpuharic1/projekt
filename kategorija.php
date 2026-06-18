<?php
include 'connect.php';

$nazivi = array('vijesti' => 'Vijesti', 'sport' => 'Sport');
$kat = isset($_GET['kategorija']) ? $_GET['kategorija'] : '';
$naziv = isset($nazivi[$kat]) ? $nazivi[$kat] : 'Kategorija';

$page_title = $naziv . ' - franceinfo';
include 'zaglavlje.php';

echo '<h2 class="naslov-stranice">' . $naziv . '</h2>';

$sql = "SELECT * FROM vijesti WHERE arhiva=0 AND kategorija = ? ORDER BY id DESC";
$stmt = mysqli_stmt_init($dbc);
$ima = false;
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, 's', $kat);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $ima = true;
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
    }
}
if (!$ima) {
    echo '<p class="prazno">Nema vijesti u ovoj kategoriji.</p>';
}

mysqli_close($dbc);
include 'podnozje.php';
