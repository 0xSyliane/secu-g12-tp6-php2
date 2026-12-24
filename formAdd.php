<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="utf-8">
		<title>Ajouter une personne</title>
		<link rel="stylesheet" href="style.css">
	</head>
	<body>
		<!-- Les données sont envoyées à addPerson.php avec la méthode POST (slide 91) -->
		<form id="form_container" action="addPerson.php" method="POST">
			<div class="form_group">
				<label class="form_label" for="form_nom">Nom:</label>
				<!-- c'est l'attribut name qui sera la clé dans $_POST (slide 92) -->
				<input type="text" id="form_nom" name="nom" class="form_field" required>
			</div>
			<div class="form_group">
				<label class="form_label" for="form_prenom">Prénom:</label>
				<input type="text" id="form_prenom" name="prenom" class="form_field" required>
			</div>
			<div class="form_group">
				<label class="form_label" for="form_points">Points:</label>
				<input type="number" id="form_points" name="points" class="form_field" required>
			</div>
			<div class="form_btn">
				<button type="submit" class="btn-form">Ajouter</button>
				<!-- Annuler : simple lien, rien n'est envoyé -->
				<a class="btn-form" href="index.php">Annuler</a>
			</div>
		</form>
	</body>
</html>
