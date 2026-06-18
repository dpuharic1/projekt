<?php if (!isset($page_title)) { $page_title = 'franceinfo'; } ?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($page_title); ?></title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<header class="site-header">
<div class="container">
<a class="logo" href="index.php">franceinfo<span>:</span></a>
</div>
<nav class="mainnav">
<div class="container">
<ul>
<li><a href="index.php">Početna</a></li>
<li><a href="kategorija.php?kategorija=vijesti">Vijesti</a></li>
<li><a href="kategorija.php?kategorija=sport">Sport</a></li>
<li><a href="unos.php">Unos</a></li>
<li><a href="administracija.php">Administracija</a></li>
</ul>
</div>
</nav>
</header>
<main>
<div class="container">
