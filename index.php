<?php
	// On démarre la session, toujours avant la balise html (slide 125)
	session_start();

	// Tableau $persons : chaque case est un tableau associatif nom, prenom, points (slide 64)
	$persons = array(
		array('nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5),
		array('nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10),
		array('nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15)
	);

	// isset vérifie si la variable existe déjà dans la session (slide 130)
	// sans ce test, les ajouts seraient perdus à chaque retour sur index.php
	if (isset($_SESSION['persons'])) {
		$persons = $_SESSION['persons'];
	} else {
		// 1ère visite : on stocke le tableau de départ dans la session (slide 125)
		$_SESSION['persons'] = $persons;
	}

	// Variables du résumé : count donne le nombre de lignes (slide 65)
	$lignes = count($persons);
	$points = 0;
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="utf-8">
		<title>CRUD Persons</title>
		<link rel="stylesheet" href="style.css">
	</head>
	<body>
		<div id="table_container">
			<!-- PHP mélangé avec le HTML pour générer les lignes (slide 27) -->
			<table id="table">
				<tr>
					<th class="col_number">N°</th>
					<th class="col_text">Nom</th>
					<th class="col_text">Prénom</th>
					<th class="col_number">Points</th>
					<th class="col_chkbox">Select</th>
				</tr>
				<?php
					// Boucle foreach avec clé => valeur (slide 69)
					foreach ($persons as $i => $p) {
						// Le numéro n'est pas stocké, il est calculé : les indices commencent à 0 (slide 63)
						$num = $i + 1;

						// On ajoute les points de la personne au total (opérateurs, slide 66)
						$points += $p['points'];

						// echo avec concaténation par le point (slide 60)
						// htmlspecialchars (pas dans le cours, vu sur php.net) : si on tape du HTML dans le nom il s'affiche comme du texte
						echo '<tr class="row">';
						echo '<td class="col_number">' . $num . '</td>';
						echo '<td class="col_text">' . htmlspecialchars($p['nom']) . '</td>';
						echo '<td class="col_text">' . htmlspecialchars($p['prenom']) . '</td>';
						echo '<td class="col_number">' . $p['points'] . '</td>';
						echo '<td class="col_chkbox"><input type="checkbox"></td>';
						echo '</tr>';
					}
				?>
			</table>
			<div id="container_summary">
				<p id="p1"><?php echo $lignes; ?> ligne(s)</p>
				<p id="p3">Total point(s)= <?php echo $points; ?></p>
			</div>
			<!-- Plus de JavaScript : chaque bouton est un lien vers une page PHP -->
			<div id="container_btn">
				<a class="btn-consol" href="dataJson.php">Console Tableau</a>
				<a class="btn-del" href="formDelete.php">Supprimer</a>
				<a class="btn-add" href="formAdd.php">Ajouter</a>
			</div>
		</div>
	</body>
</html>
