<?php

$nom ="resu" ;
$prenom = "__9";
$formation ="IAP";

$note = 12; 
$Note = 16; 



$presentation = " Je m'appelle " . $nom . " " . $prenom . " je fais des etudes en " . $formation . ". <br>";
echo $presentation;
$presentation = " Je m'appelle " . $nom . " " . $prenom . " je fais des études en " . $formation . "," ;
$presentation .= " J'apprends PHP.";
echo $presentation;

echo "<br>1er note : $note, 2eme note : $Note<br>";

?>
