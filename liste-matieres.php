<?php
$connexion=mysqli_connect("localhost","root","","uadb-cours");
if(!$connexion){
	echo "echec de la connexion";
}
$sql="SELECT * FROM matieres";
$resultat=mysqli_query($connexion,$sql);
while($ligne=mysqli_fetch_assoc($resultat)){
	echo $ligne["id_matiere"] . " - " . $ligne["intitule"] . " - " .$ligne["semestre"];
	echo " <a href='supprimer-matiere.php?id=" . $ligne["id_matiere"] . "'>supprimer</a><br>";
}
?>

