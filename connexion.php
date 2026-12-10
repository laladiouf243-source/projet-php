<?php
$connexion=mysqli_connect("localhost","root","","uadb-cours");
if($connexion){
	echo " connexion a la base reussie";
}
else
{
	echo "erreur de connexion";
}
?>