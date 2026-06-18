<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: unos.php');
    exit;
}

$naslov = isset($_POST['naslov']) ? $_POST['naslov'] : '';
$sazetak = isset($_POST['sazetak']) ? $_POST['sazetak'] : '';
$tekst = isset($_POST['tekst']) ? $_POST['tekst'] : '';
$kategorija = isset($_POST['kategorija']) ? $_POST['kategorija'] : '';
$datum = date('d.m.Y.');
$arhiva = isset($_POST['arhiva']) ? 1 : 0;

$slika = '';
if (isset($_FILES['slika']) && $_FILES['slika']['name'] != '') {
    $slika = $_FILES['slika']['name'];
    move_uploaded_file($_FILES['slika']['tmp_name'], 'img/' . $slika);
}

$sql = "INSERT INTO vijesti (datum, naslov, sazetak, tekst, slika, kategorija, arhiva) VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_stmt_init($dbc);
$uspjeh = false;
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, 'ssssssi', $datum, $naslov, $sazetak, $tekst, $slika, $kategorija, $arhiva);
    $uspjeh = mysqli_stmt_execute($stmt);
}

$page_title = 'Unos vijesti - franceinfo';
include 'zaglavlje.php';

if ($uspjeh) {
    $nazivi = array('vijesti' => 'Vijesti', 'sport' => 'Sport');
    $kat = isset($nazivi[$kategorija]) ? $nazivi[$kategorija] : $kategorija;

    echo '<p class="poruka uspjeh">Vijest je uspješno spremljena.</p>';

    echo '<article class="clanak">';
    echo '<p class="kategorija">' . $kat . '</p>';
    echo '<h1>' . htmlspecialchars($naslov, ENT_NOQUOTES) . '</h1>';
    echo '<p class="meta">AUTOR: Redakcija &middot; OBJAVLJENO: ' . $datum . '</p>';
    echo '<div class="glavna-slika">';
    if ($slika != '') {
        echo '<img src="img/' . $slika . '" alt="' . htmlspecialchars($naslov) . '">';
    } else {
        echo '<div class="placeholder">nema slike</div>';
    }
    echo '</div>';
    echo '<p class="lead">' . htmlspecialchars($sazetak, ENT_NOQUOTES) . '</p>';
    echo '<div class="tekst">' . nl2br(htmlspecialchars($tekst, ENT_NOQUOTES)) . '</div>';
    echo '</article>';
} else {
    echo '<p class="poruka greska">Greška kod spremanja vijesti.</p>';
}

mysqli_close($dbc);
include 'podnozje.php';
