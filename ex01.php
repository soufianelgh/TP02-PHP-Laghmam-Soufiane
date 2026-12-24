<?php


// commentaire sur un ligne

/* commentaire
 * sur 
 * plusieurs 
 * lignes
 */

// utilisation de la syntaxe courte




$prenom = "Yassine";
$nom = "Ali";
$group = "G2";

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>TP PHP - Exercice 1</title>
</head>
<body>
	<h1><?php echo "Bienvenue dans mon TP PHP\n"; ?></h1>
	<p>Prenom : <?php echo htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'); ?></p>
	<p>Nom : <?php echo htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'); ?></p> 
	<p>Groupe : <?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?></p>

<p><?= "Fin de l'exercice 1 avec la syntaxe courte." ?></p>

</body>
</html>

