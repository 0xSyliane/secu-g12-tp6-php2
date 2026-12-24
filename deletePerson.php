<?php
	// Ouverture de la session (slide 125)
	session_start();

	// Accès direct à la page : retour à l'accueil (isset, slide 130)
	if (!isset($_SESSION['persons']) || !isset($_POST['id'])) {
		header('Location: index.php');
		exit;
	}

	// Récupération de l'id envoyé en POST (slide 92) et conversion en entier (slide 62)
	$id = (int) $_POST['id'];

	// Validation : le numéro doit exister dans le tableau (count slide 65, if slide 67)
	if ($id < 1 || $id > count($_SESSION['persons'])) {
		echo "Aucune personne avec cet ID !<br>";
		echo '<a href="formDelete.php">Retour</a>';
		exit;
	}

	// array_splice supprime 1 élément et décale les suivants, donc les numéros restent bons (slide 65)
	// -1 car l'affichage commence à 1 alors que le tableau commence à 0
	array_splice($_SESSION['persons'], $id - 1, 1);

	// Redirection vers index.php (énoncé du TP, slide 9)
	header('Location: index.php');
	exit;
?>
