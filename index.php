<?php

require_once("Client.php");
require_once("Plat.php");
require_once("Commande.php");
require_once("Commande_plat.php");

/* session_start();
	var_dump($_SESSION["mes_commandes"]); */

/*
if (!empty($_POST["name"]) || !empty($_POST["email"]) || !empty($_POST["number"]) && !empty($_POST["adresse"])) {
	$name = htmlspecialchars(trim($_POST["name"]));
	$email = htmlspecialchars(trim($_POST["email"]));
	$number = htmlspecialchars(trim($_POST["number"]));
	$adresse = htmlspecialchars(trim($_POST["adresse"]));
	$name_plat = htmlspecialchars(trim($_POST["plat"]));
	$quantite = htmlspecialchars(trim($_POST["quantite"]));
	$status = "En cours";
	echo "$name,$email,$number,$adresse";

	$client = new Client($name, $email, $number, $adresse);

	var_dump($client);

	$name = "";
	$email = "";
	$number = "";
	$adresse = "";
} 
if (!empty($_POST["plat"]) || !empty($_POST["price"])) {
	$plat = htmlspecialchars(trim($_POST["plat"]));
	$price = htmlspecialchars(trim($_POST["price"]));


	echo "$plat,$price";

	$plat_creer = new Plat($plat, $price);

	var_dump($plat_creer);

	$plat = "";
	$price = "";
} 
*/

if (!$_POST["faire_choix"] && !empty($_POST["choix"])) {
	$quantite = $_POST["quantite"];
	
	$plats = [];

	foreach ($_POST['choix'] as $jsonItem) {
		$plat = json_decode($jsonItem, true);

		if ($plat && isset($plat['name']) && isset($plat['prix'])) {
			$plats[] = [
				"name" => htmlspecialchars(trim($plat['name'])),
				"prix" => floatval($plat['prix'])
			];
		}
	}

	$plat_commander = new Commande_plat($plats, $quantite);

	$commandes = new Commande($client, $plat_commander);
	
	var_dump($commandes->getInfo()["client"]);
	echo "Vous pouvez encore choisir autre menu";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
	<title>Apprendre Poo</title>
	<style>
		table {
			margin: 20px;
			width: 50%;
		}

		td,
		tr,
		th {
			border: 1px solid black;
			padding: 0px 10px;
		}
	</style>
</head>

<body>
	<h1 class="text-3xl font-bold " style="text-align:center;margin:15px 0">Apprendre Poo</h1>

	<div class="tableau">
		<table>
			<thead>
				<tr>
					<th>Nom du client</th>
					<th>Plat commander</th>
					<th>Prix unitaire</th>
					<th>Quantité commander</th>
					<th>Prix total de la commande</th>
					<th>Status de la commande</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($commandes as $commande) : ?>
					<tr>
						<td><?= $commande->getInfo()["client"]->getInfo()["name"] ?></td>
						<td><?= $commande->getInfo()["plat_commander"]["plat"]->getInfo()["name"] ?></td>
						<td><?= $commande->getInfo()["plat_commander"]["plat"]->getInfo()["price"] ?></td>
						<td><?= $commande->getInfo()["plat_commander"]["quantite"] ?></td>
						<td><?= $commande->getInfo()["plat_commander"]["total"] ?></td>
						<td><?= $commande->getInfo()["statut"] ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr>
					<th>Prix Total des commandes</th>
					<th></th>
					<th></th>
					<th></th>
					<th><?= $commandes->getInfo()["prix_total"] ?></th>
				</tr>
			</tfoot>
		</table>
		<a href="formulaire.php" style="margin-left: 10px;">Passer une commande</a>
	</div>



</body>

</html>