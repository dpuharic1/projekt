<?php
include 'connect.php';

$poruka = '';
$tip = 'info';

if (isset($_POST['registracija'])) {
    $ime = $_POST['ime'];
    $prezime = $_POST['prezime'];
    $username = $_POST['korisnicko_ime'];
    $pass = $_POST['lozinka'];
    $pass2 = $_POST['lozinka2'];

    if ($ime == '' || $prezime == '' || $username == '' || $pass == '') {
        $poruka = 'Sva polja su obavezna.';
        $tip = 'greska';
    } elseif ($pass != $pass2) {
        $poruka = 'Lozinke nisu iste.';
        $tip = 'greska';
    } else {
        $sql = "SELECT id FROM korisnik WHERE korisnicko_ime = ?";
        $stmt = mysqli_stmt_init($dbc);
        mysqli_stmt_prepare($stmt, $sql);
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $poruka = 'Korisničko ime već postoji.';
            $tip = 'greska';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $razina = 0;
            $sql = "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_stmt_init($dbc);
            mysqli_stmt_prepare($stmt, $sql);
            mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $username, $hash, $razina);
            if (mysqli_stmt_execute($stmt)) {
                $poruka = 'Korisnik je uspješno registriran. Sada se možete prijaviti.';
                $tip = 'uspjeh';
            } else {
                $poruka = 'Greška kod registracije.';
                $tip = 'greska';
            }
        }
    }
}

$page_title = 'Registracija - franceinfo';
include 'zaglavlje.php';

echo '<h1 class="naslov-stranice">Registracija</h1>';
if ($poruka != '') {
    echo '<p class="poruka ' . $tip . '">' . $poruka . '</p>';
}
if ($tip == 'uspjeh') {
    echo '<p><a href="administracija.php">Prijavite se &raquo;</a></p>';
} else {
?>
<form class="forma" action="registracija.php" method="POST">
<div class="form-item">
<label for="ime">Ime</label>
<div class="form-field"><input type="text" name="ime" id="ime" required></div>
</div>
<div class="form-item">
<label for="prezime">Prezime</label>
<div class="form-field"><input type="text" name="prezime" id="prezime" required></div>
</div>
<div class="form-item">
<label for="korisnicko_ime">Korisničko ime</label>
<div class="form-field"><input type="text" name="korisnicko_ime" id="korisnicko_ime" required></div>
</div>
<div class="form-item">
<label for="lozinka">Lozinka</label>
<div class="form-field"><input type="password" name="lozinka" id="lozinka" required></div>
</div>
<div class="form-item">
<label for="lozinka2">Ponovite lozinku</label>
<div class="form-field"><input type="password" name="lozinka2" id="lozinka2" required></div>
</div>
<div class="form-item">
<button type="submit" name="registracija">Registracija</button>
</div>
</form>
<?php
}
mysqli_close($dbc);
include 'podnozje.php';
