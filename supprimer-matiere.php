<?php
$connexion=mysqli_connect("localhost","root","","uadb-cours");
if(!$connexion){
	echo "echec de la connexion";
}
$id=$_GET["id"];
$sql="DELETE FROM matieres WHERE id_matiere='$id'";
mysqli_query($connexion,$sql);
header("Location:liste-matieres.php");
exit;
?>
