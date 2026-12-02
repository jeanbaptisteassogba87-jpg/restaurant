<?php require_once 'auth.php' ?>

<h3>AJOUT PLAT </h3><br />
<form action = '' method = 'POST'>
	<label>Nom plat : </label>
	<input type="text" placeholder= "Entrez le nom du plat " name ="nom_plat" required/><br /><br />
	<label>Catégorie : </label>
	<select>
		<option disabled selected > --Choisir-- </option>
		<option>Entrée</option>
		<option>Plat</option>
		<option>Dessert</option>
		<option>Boisson</option>
	</select><br /><br />
	<label>Prix : </label>
	<input type="number" placeholder= "Entrez le prix " name ="prix" required /><br /><br />
	<label>Disponibilité  : </label>
	<input type = "checkbox" name = "dispo" value = "Disponible"/> <br /><br />
	<label>Photo : </label>
	<input type = "file"  name= "fichier"/> <br /><br />
	
	<input type = "submit"  name= "btn" value = "ajouter" />
	<input type = "submit"  name= "btn" value = "annuler" />
</form>
