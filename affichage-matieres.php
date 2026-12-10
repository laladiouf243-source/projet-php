<?php
$connexion=mysqli_connect("localhost","root","","uadb-cours");
if(!$connexion){
	echo " echec de la connexion";
}
$resultat=mysqli_query($connexion, "SELECT * FROM matieres");
?>
<table border="1">
<tr>
<th>Id</th>
<th>Intitule</th>
<th>semestre</th>
</tr>
<?php while ($ligne=mysqli_fetch_assoc($resultat)){?>
<tr>
<td><?php echo $ligne["id_matiere"]; ?></td>
<td><?php echo $ligne["intitule"]; ?></td>
<td><?php echo $ligne["semestre"]; ?></td>
</tr>
<?php
} 
?>
</table>