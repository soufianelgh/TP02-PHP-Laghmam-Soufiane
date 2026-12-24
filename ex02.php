<?php

$nom ="Ali" ;
$prenom = "Yassine";
$age = 20;
$formation ="Programmation Web 2";

$presentation = " Je m'appelle " . $prenom . " " . $nom . ", j'ai " . $age . " ans et je suis en formation " . $formation . ".";
$presentation .= " J'apprends PHP.";

$note = 12; 
$Note = 16; 

?>

<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>Exercice 02</title>
</head>
<body>
	<h1>Exercice 2</h1>
	<p><?= htmlspecialchars($presentation, ENT_QUOTES, 'UTF-8') ?></p>
	<p>Note ($note) : <?= $note ?></p>
	<p>Note ($Note) : <?= $Note ?></p>
</body>
</html>

