<?php
$page_title = 'Unos vijesti - franceinfo';
include 'zaglavlje.php';
?>
<h1 class="naslov-stranice">Unos nove vijesti</h1>
<form class="forma" name="unos" action="skripta.php" method="POST" enctype="multipart/form-data">
<div class="form-item">
<label for="naslov">Naslov vijesti</label>
<div class="form-field">
<input type="text" name="naslov" id="naslov" autofocus required>
</div>
</div>
<div class="form-item">
<label for="sazetak">Kratki sadržaj vijesti</label>
<div class="form-field">
<textarea name="sazetak" id="sazetak" rows="3" required></textarea>
</div>
</div>
<div class="form-item">
<label for="tekst">Sadržaj vijesti</label>
<div class="form-field">
<textarea name="tekst" id="tekst" rows="8" required></textarea>
</div>
</div>
<div class="form-item">
<label for="slika">Slika</label>
<div class="form-field">
<input type="file" name="slika" id="slika" accept="image/*" required>
</div>
</div>
<div class="form-item">
<label for="kategorija">Kategorija vijesti</label>
<div class="form-field">
<select name="kategorija" id="kategorija">
<option value="vijesti">Vijesti</option>
<option value="sport">Sport</option>
</select>
</div>
</div>
<div class="form-item">
<label><input type="checkbox" name="arhiva"> Spremi u arhivu (ne prikazuj na naslovnici)</label>
</div>
<div class="form-item">
<button type="reset">Poništi</button>
<button type="submit">Prihvati</button>
</div>
</form>
<?php
include 'podnozje.php';
