<?php
require_once 'Connexion.php';

$connexion = new Connexion();
$pdo = $connexion->connect();

$sql = "SELECT * FROM plat";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$result_plats = $stmt->fetchALL(PDO::FETCH_ASSOC);
//var_dump($result_plats);
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Réservation vole</title>
	<style>
		a {
			text-decoration: none;
		}

		input {
			width: 100%;
			height: 40px;
			border-radius: 6px;
			padding-left: 10px;
			border: none;
		}

		input:focus {
			outline: none;
		}

		/* login */
		.auth {
			height: 100vh;
			width: 100%;
			display: flex;
			justify-content: center;
			align-items: center;
		}

		.auth-form {
			width: 500px;
			background-color: #eee;
			padding: 25px;
			border-radius: 10px;
			box-shadow: 0px 0px 30px 0px #0000004e;
		}

		.auth-form h2 {
			text-align: center;
			margin-bottom: 25px;
			font-size: 2rem;
		}

		.form_item {
			margin-bottom: 20px;
		}

		.form_item label {
			margin: 7px 0;
		}

		.form_item:last-child {
			text-align: center;
			margin-top: 30px;
		}

		.form_btn {
			padding: 12px 25px;
			background-color: blue;
			color: #fff;
			border: transparent;
			border-radius: 6px;
			font-weight: 600;
			cursor: pointer;
			margin: 20px 0;
		}

		.form_btn:hover {
			background-color: rgba(16, 16, 150, 0.861);
		}


		.disable {
			display: none;
		}
	</style>
</head>

<body>
	<div class="auth">
		<form class="form auth-form " id="form_1">

			<div class="form_item">
				<h2>Information du client</h2>
				<label for="name">Votre Nom:</label>
				<input type="text" name="name" id="nom_client" />
				<label for="email">Votre Email:</label>
				<input type="email" name="email" id="email" />
				<label for="number">Votre Numéro:</label>
				<input type="number" name="number" id="number" />
				<label for="adresse">Votre adresse:</label>
				<input type="text" name="adresse" id="adresse" />

			</div>

			<div class="button">
				<button class="form_btn" name="envoyer" type="submit" id="envoyer"> Envoyer </button>
			</div>

		</form>

		<!-- 2e Formu -->

		<form class="form auth-form disable" id="form_2">
			<div class="form_item">
				<h2>Creer des plats a commander</h2>
				<label for="plat">Nom du plat:</label>
				<input type="text" name="plat" id="name_plat" />
				<label for="price">Prix du plat:</label>
				<input type="text" name="price" id="price_plat" />
			</div>
			<div class="button">
				<button class="form_btn" name="creer_plat" type="submit" id="creer_plat"> Creer votre plat </button>
			</div>
		</form>
		<!-- 3e Formu -->
		<form class="form auth-form disable" id="form_3" method="post" action="index.php">
			<div class="form_item">
				<h2>Passer sa commande</h2>
				<label for="plat_commander">Choisissez votre plat:</label><br>
				<select name="choix[]" style="width: 100%; margin: 10px 5px;">
					<option disabled>Selectionnez votre plat</option>

					<?php foreach ($result_plats as $result_plat) : ?>
						<?php
						/* session_start();
						$_SESSION["mes_commandes"]=[]; */

						$plat_json = json_encode([
							"name" => $result_plat['Nom'],
							"prix" => $result_plat['Price']
						]);

						$plat_json_safe = htmlspecialchars($plat_json, ENT_QUOTES, 'UTF-8');
						//$_SESSION["mes_commandes"][] = $plat_json_safe;
						?>
						<option value='<?= $plat_json_safe ?>'>
							<?= $result_plat['Nom'] . " - Prix du plat: " . $result_plat['Price'] ?>
						</option>
					<?php endforeach; ?>
				</select><br>
				<label for="quantite">La quantitée a commander:</label>
				<input type="number" name="quantite" />
			</div>
			<div class="button">
				<button class="form_btn" id="multi_choix" name="commander">Passer mes commandes</button>
				<button class="form_btn" type="submit" id="faire_choix" name="faire_choix"> Faire un choix </button>
			</div>
			<a href="index.php" style="margin-left: 10px">Voir les commandes</a>
		</form>
	</div>



	<script>
		const form_1 = document.getElementById("form_1")
		const form_2 = document.getElementById("form_2")
		const form_3 = document.getElementById("form_3")
		const nom_client = document.getElementById("nom_client")
		const email = document.getElementById("email")
		const number = document.getElementById("number")
		const adresse = document.getElementById("adresse")
		const name_plat = document.getElementById("name_plat")
		const price_plat = document.getElementById("price_plat")

		const envoyer = document.getElementById("envoyer")
		const creer_plat = document.getElementById("creer_plat")

		form_1.addEventListener("submit", function(e) {
			e.preventDefault();
			if (nom_client === "" || email === "" || number === "" || adresse === "") {
				alert("Veillez remplir tout les champs")

			} else {
				const formData = new FormData(form_1);

				fetch("index.php", {
						method: "POST",
						body: formData
					})
					.then(res => res.text())
					.then(data => {
						//  Affiche la réponse du serveur PHP
						//document.getElementById("reponse").innerHTML = data;
						form_1.classList.add('disable')
						form_2.classList.remove('disable')
					})
					.catch(err => {
						console.error("Erreur:", err);
					});
			}

		});
		form_2.addEventListener("submit", function(e) {
			e.preventDefault();
			if (name_plat === "" || price_plat === "") {
				alert("Veillez remplir tout les champs")
			} else {
				const formData = new FormData(form_2);

				fetch("index.php", {
						method: "POST",
						body: formData
					})
					.then(res => res.text())
					.then(data => {
						//  Affiche la réponse du serveur PHP
						//document.getElementById("reponse").innerHTML = data;
						form_2.classList.add('disable')
						form_3.classList.remove('disable')
					})
					.catch(err => {
						console.error("Erreur:", err);
					});
			}

		});
		/* 	form_3.addEventListener("submit", function(e) {
			e.preventDefault(); 

			const formData = new FormData(form_3);

			fetch("index.php", {
					method: "POST",
					body: formData
				})
				.then(res => res.text())
				.then(data => {
					//  Affiche la réponse du serveur PHP
					//document.getElementById("reponse").innerHTML = data;
				})
				.catch(err => {
					console.error("Erreur:", err);
				});
		});
 */


		//const commander = document.getElementById("commander")




		creer_plat.addEventListener("click", (e) => {
			//console.log("jai ete dans le 2")

		})
	</script>
</body>

</html>