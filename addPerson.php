<?php
	// On ouvre la session pour retrouver le tableau persons (slide 125)
	session_start();

	// Si on arrive ici sans être passé par index.php ou par le formulaire, on retourne à l'accueil
	// (isset slide 130, opérateur logique || slide 66)
	if (!isset($_SESSION['persons']) || !isset($_POST['nom']) || !isset($_POST['prenom']) || !isset($_POST['points'])) {
		header('Location: index.php');
		exit;
	}

	// Récupérer les valeurs du formulaire avec la superglobale $_POST (slides 76 et 92)
	// trim enlève les espaces au début et à la fin (slide 130)
	$nom = trim($_POST['nom']);
	$prenom = trim($_POST['prenom']);
	$points = trim($_POST['points']);

	// Validation côté serveur, car le required du HTML peut être contourné (condition if, slide 67)
	// is_numeric : même principe que is_int et is_string (slide 62) mais marche avec le texte reçu du formulaire
	if ($nom == "" || $prenom == "" || !is_numeric($points)) {
		echo "Formulaire incomplet !<br>";
		echo '<a href="formAdd.php">Retour</a>';
		exit;
	}

	// Ajout à la fin du tableau avec [] (slide 63), points est converti en entier par un cast (slide 62)
	$_SESSION['persons'][] = array('nom' => $nom, 'prenom' => $prenom, 'points' => (int) $points);

	// Redirection vers la page principale (donnée dans l'énoncé du TP, slide 8)
	header('Location: index.php');
	exit;
?>
