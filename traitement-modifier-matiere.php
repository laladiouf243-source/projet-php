<?php
$connexion=mysqli_connect("localhost","root","","uadb-cours");
if(!$connexion){
	echo" echec de la connexion";
}
$id=$_POST["nouveauId"];
$intitule=$_POST["nouveauIntitule"];
$semestre=$_POST["nouveauSemestre"];
$sql="UPDATE matieres SET intitule='$intitule',semestre='$semestre' WHERE id_matiere='$id'";
$resultat=mysqli_query($connexion,$sql);
if($resultat){
echo " modification realisee avec succes";
}
else{
	echo " erreur de modification";
}
?>