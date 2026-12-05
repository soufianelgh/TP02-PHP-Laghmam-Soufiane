<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// un commentaire 
/* 
	multi-lignes 
	commentaire
*/

$nom = "Frankenstein";
$prenom = "Victor";
$groupe = 02;
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Presentation</title>
</head>
<body>

<?php echo "Bienvenue dans mon TP PHP\n"; ?><br>
<ul><?php echo "Nom : $nom";?></ul>
<ul><?php echo "Prenom : $prenom";?></ul>
<ul><?php echo "Groupe : $groupe";?></ul>

</body>
</html>

