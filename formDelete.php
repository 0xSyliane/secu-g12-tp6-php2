<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="utf-8">
		<title>Supprimer une personne</title>
		<link rel="stylesheet" href="style.css">
	</head>
	<body>
		<!-- Même principe que formAdd.php : envoi en POST (slide 91) -->
		<form id="form_container" action="deletePerson.php" method="POST">
			<div class="form_group">
				<!-- L'ID est le N° affiché dans le tableau de index.php -->
				<label class="form_label" for="form_id">ID:</label>
				<input type="number" id="form_id" name="id" class="form_field" min="1" required>
			</div>
			<div class="form_btn">
				<button type="submit" class="btn-form">Supprimer</button>
				<a class="btn-form" href="index.php">Annuler</a>
			</div>
		</form>
	</body>
</html>
