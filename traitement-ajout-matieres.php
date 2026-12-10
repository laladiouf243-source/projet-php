<?php
$connexion=mysqli_connect("localhost","root","","uadb-cours");
if (!$connexion){
	echo("echec de la connexion");
}
$intitule=$_POST["intitule"];
$semestre=$_POST["semestre"];
$sql="INSERT INTO matieres ( intitule, semestre) VALUES('$intitule','$semestre')";
$resultat=mysqli_query($connexion,$sql);
if($resultat){
	echo "insertion a la base reussie";
}else{
	echo "erreur d'insertion";
}
?>
