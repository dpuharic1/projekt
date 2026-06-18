<?php
include 'connect.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sql = "SELECT * FROM vijesti WHERE id = ?";
$stmt = mysqli_stmt_init($dbc);
$vijest = null;
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $vijest = mysqli_fetch_assoc($result);
}

$page_title = $vijest ? $vijest['naslov'] . ' - franceinfo' : 'franceinfo';
include 'zaglavlje.php';

if ($vijest) {
    $nazivi = array('vijesti' => 'Vijesti', 'sport' => 'Sport');
    $kat = isset($nazivi[$vijest['kategorija']]) ? $nazivi[$vijest['kategorija']] : $vijest['kategorija'];

    echo '<article class="clanak">';
    echo '<p class="kategorija">' . $kat . '</p>';
    echo '<h1>' . htmlspecialchars($vijest['naslov'], ENT_NOQUOTES) . '</h1>';
    echo '<p class="meta">AUTOR: Redakcija &middot; OBJAVLJENO: ' . $vijest['datum'] . '</p>';
    echo '<div class="glavna-slika">';
    if ($vijest['slika'] != '') {
        echo '<img src="img/' . $vijest['slika'] . '" alt="' . htmlspecialchars($vijest['naslov']) . '">';
    } else {
        echo '<div class="placeholder">nema slike</div>';
    }
    echo '</div>';
    echo '<p class="lead">' . htmlspecialchars($vijest['sazetak'], ENT_NOQUOTES) . '</p>';
    echo '<div class="tekst">' . nl2br(htmlspecialchars($vijest['tekst'], ENT_NOQUOTES)) . '</div>';
    echo '</article>';
} else {
    echo '<p class="prazno">Vijest nije pronađena.</p>';
}

mysqli_close($dbc);
include 'podnozje.php';
