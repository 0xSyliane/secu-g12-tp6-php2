<?php
	// On récupère les données de la session (slide 125)
	session_start();

	// Si la session n'existe pas encore on passe d'abord par index.php (slide 130)
	if (!isset($_SESSION['persons'])) {
		header('Location: index.php');
		exit;
	}

	$persons = $_SESSION['persons'];
	$lignes = count($persons); // slide 65

	// Total des points avec une boucle foreach (slide 69)
	$points = 0;
	foreach ($persons as $p) {
		$points += $p['points'];
	}

	// Encodage des 3 variables en JSON, avec retours à la ligne (slides 131 et 132)
	// JSON_UNESCAPED_UNICODE (vu sur php.net) pour garder les accents lisibles
	$json = json_encode([
		"data" => $persons,
		"lignes" => $lignes,
		"points" => $points
	], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="utf-8">
		<title>Console Tableau</title>
		<link rel="stylesheet" href="style.css">
	</head>
	<body>
		<div id="json_container">
			<!-- Affichage du JSON dans une balise pre (slide 132) -->
			<pre><?php echo htmlspecialchars($json); ?></pre>
			<div class="form_btn">
				<a class="btn-form" href="index.php">Retour</a>
			</div>
		</div>
	</body>
</html>
