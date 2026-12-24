<?php

$entier = 42;
$chaineNombre = '42';
$flottant = 15.8;
$vrai = true;
$faux = false;
$nul = null;

$chaineEnInt = (int) $chaineNombre;
$flottantEnInt = (int) $flottant;
$entierEnChaine = (string) $entier;

$boolZero = (bool) 0;
$boolChaineZero = (bool) '0';
$boolPhp = (bool) 'PHP';
$boolTableauVide = (bool) [];

?>


<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>Exercice 4</title>
</head>
<body>
	<h1>Exercice 4 : types et conversions</h1>

	<h2>1. Variables initiales avec (var_dump)</h2>
	<pre><?php 
	var_dump($entier, $chaineNombre, $flottant, $vrai, $faux, $nul);
?></pre>

	<h2>2. Conversions de base</h2>
	<pre><?php
	var_dump($chaineEnInt, $flottantEnInt, $entierEnChaine);
	?></pre>

	<h2>3. Affichage de "true" et "false"</h2>
	<p>echo true : "<?php echo $vrai; ?>"</p>
	<p>echo false : "<?php echo $false; ?>"</p>
	<pre><?php
	var_dump($vrai, $faux);
	?></pre>

	<h2>4. Conversions vers bool</h2>
	<pre><?php
	var_dump($boolZero, $boolChaineZero, $boolPhp, $boolTableauVide);
	?></pre>
</body>
</html>

