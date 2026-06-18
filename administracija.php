<?php
session_start();
include 'connect.php';

if (isset($_GET['odjava'])) {
    session_unset();
    session_destroy();
    header('Location: administracija.php');
    exit;
}

$poruka_login = '';
if (isset($_POST['prijava'])) {
    $u = isset($_POST['korisnicko_ime']) ? $_POST['korisnicko_ime'] : '';
    $p = isset($_POST['lozinka']) ? $_POST['lozinka'] : '';

    $sql = "SELECT ime, lozinka, razina FROM korisnik WHERE korisnicko_ime = ?";
    $stmt = mysqli_stmt_init($dbc);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 's', $u);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $korisnik = mysqli_fetch_assoc($result);
        if ($korisnik && password_verify($p, $korisnik['lozinka'])) {
            $_SESSION['ime'] = $korisnik['ime'];
            $_SESSION['razina'] = $korisnik['razina'];
        } else {
            $poruka_login = 'nije_ok';
        }
    }
}

$prijavljen = isset($_SESSION['ime']);
$admin = $prijavljen && $_SESSION['razina'] == 1;

if (isset($_POST['delete']) && $admin) {
    $id = (int) $_POST['id'];

    $sql = "SELECT slika FROM vijesti WHERE id = ?";
    $stmt = mysqli_stmt_init($dbc);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $red = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($red && $red['slika'] != '' && file_exists('img/' . $red['slika'])) {
            unlink('img/' . $red['slika']);
        }
    }

    $sql = "DELETE FROM vijesti WHERE id = ?";
    $stmt = mysqli_stmt_init($dbc);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
    }
}

if (isset($_POST['update']) && $admin) {
    $id = (int) $_POST['id'];
    $naslov = $_POST['naslov'];
    $sazetak = $_POST['sazetak'];
    $tekst = $_POST['tekst'];
    $kategorija = $_POST['kategorija'];
    $arhiva = isset($_POST['arhiva']) ? 1 : 0;
    $slika = $_POST['stara_slika'];
    if (isset($_FILES['slika']) && $_FILES['slika']['name'] != '') {
        $nova = $_FILES['slika']['name'];
        if ($slika != '' && $slika != $nova && file_exists('img/' . $slika)) {
            unlink('img/' . $slika);
        }
        $slika = $nova;
        move_uploaded_file($_FILES['slika']['tmp_name'], 'img/' . $slika);
    }

    $sql = "UPDATE vijesti SET naslov=?, sazetak=?, tekst=?, slika=?, kategorija=?, arhiva=? WHERE id=?";
    $stmt = mysqli_stmt_init($dbc);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, 'sssssii', $naslov, $sazetak, $tekst, $slika, $kategorija, $arhiva, $id);
        mysqli_stmt_execute($stmt);
    }
}

$page_title = 'Administracija - franceinfo';
include 'zaglavlje.php';

if ($admin) {
    echo '<h1 class="naslov-stranice">Administracija</h1>';
    echo '<p>Prijavljeni ste kao ' . htmlspecialchars($_SESSION['ime'], ENT_NOQUOTES) . '. <a href="administracija.php?odjava=1">Odjava</a></p>';

    $result = mysqli_query($dbc, "SELECT * FROM vijesti ORDER BY id DESC");
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $n = htmlspecialchars($row['naslov'], ENT_COMPAT);
            $s = htmlspecialchars($row['sazetak'], ENT_NOQUOTES);
            $t = htmlspecialchars($row['tekst'], ENT_NOQUOTES);

            echo '<div class="admin-zapis">';
            echo '<form action="administracija.php" method="POST" enctype="multipart/form-data">';
            echo '<div class="form-item"><label>Naslov</label><div class="form-field"><input type="text" name="naslov" value="' . $n . '"></div></div>';
            echo '<div class="form-item"><label>Kratki sadržaj</label><div class="form-field"><textarea name="sazetak" rows="2">' . $s . '</textarea></div></div>';
            echo '<div class="form-item"><label>Sadržaj</label><div class="form-field"><textarea name="tekst" rows="5">' . $t . '</textarea></div></div>';
            echo '<div class="form-item"><label>Slika</label><div class="form-field"><input type="file" name="slika">';
            if ($row['slika'] != '') {
                echo '<img class="mini-slika" src="img/' . $row['slika'] . '" alt="">';
            }
            echo '</div></div>';
            echo '<div class="form-item"><label>Kategorija</label><div class="form-field"><select name="kategorija">';
            echo '<option value="vijesti"' . ($row['kategorija'] == 'vijesti' ? ' selected' : '') . '>Vijesti</option>';
            echo '<option value="sport"' . ($row['kategorija'] == 'sport' ? ' selected' : '') . '>Sport</option>';
            echo '</select></div></div>';
            echo '<div class="form-item"><label><input type="checkbox" name="arhiva"' . ($row['arhiva'] == 1 ? ' checked' : '') . '> Arhivirano (ne prikazuj na naslovnici)</label></div>';
            echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
            echo '<input type="hidden" name="stara_slika" value="' . htmlspecialchars($row['slika']) . '">';
            echo '<button type="submit" name="update">Izmijeni</button>';
            echo '<button type="submit" name="delete" class="btn-brisi">Izbriši</button>';
            echo '</form>';
            echo '</div>';
        }
    } else {
        echo '<p class="prazno">Nema vijesti u bazi.</p>';
    }
} elseif ($prijavljen) {
    echo '<p class="poruka info">Bok ' . htmlspecialchars($_SESSION['ime'], ENT_NOQUOTES) . '! Uspješno ste prijavljeni, ali nemate administratorska prava. <a href="administracija.php?odjava=1">Odjava</a></p>';
} else {
    if ($poruka_login == 'nije_ok') {
        echo '<p class="poruka greska">Pogrešno korisničko ime ili lozinka. Ako nemate račun, <a href="registracija.php">registrirajte se</a>.</p>';
    }
    echo '<h1 class="naslov-stranice">Prijava</h1>';
    echo '<form class="forma" action="administracija.php" method="POST">';
    echo '<div class="form-item"><label for="korisnicko_ime">Korisničko ime</label><div class="form-field"><input type="text" name="korisnicko_ime" id="korisnicko_ime"></div></div>';
    echo '<div class="form-item"><label for="lozinka">Lozinka</label><div class="form-field"><input type="password" name="lozinka" id="lozinka"></div></div>';
    echo '<div class="form-item"><button type="submit" name="prijava">Prijava</button></div>';
    echo '<p>Nemate račun? <a href="registracija.php">Registracija</a></p>';
    echo '</form>';
}

mysqli_close($dbc);
include 'podnozje.php';
