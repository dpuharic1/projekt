<?php
$dbc = mysqli_connect('localhost', 'root', '', 'vijesti') or die('Greska kod spajanja na bazu.');
mysqli_set_charset($dbc, 'utf8mb4');
