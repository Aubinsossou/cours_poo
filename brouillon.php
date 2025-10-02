<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>MaCuisinePerso</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ÉTAPE 1 : Infos client -->
  <section id="form1" class="form-step active">
    <h2>👋 Dites-nous qui vous êtes</h2>
    <form>
      <label>Prénom: <input type="text" name="name" required></label><br>
      <label>Email: <input type="email" name="email" required></label><br>
      
      <label>Allergies:</label><br>
      <input type="checkbox" name="allergies" value="gluten"> Gluten
      <input type="checkbox" name="allergies" value="lactose"> Lactose
      <input type="checkbox" name="allergies" value="arachides"> Arachides<br>

      <label>Régime:</label>
      <select name="regime">
        <option value="standard">Standard</option>
        <option value="vegetarien">Végétarien</option>
        <option value="vegan">Vegan</option>
        <option value="halal">Halal</option>
      </select><br><br>

      <button type="button" onclick="nextStep(1)">Étape suivante ➡️</button>
    </form>
  </section>

  <!-- ÉTAPE 2 : Création de plat -->
  <section id="form2" class="form-step">
    <h2>🍱 Créez votre plat</h2>
    <form>
      <label>Base :</label>
      <select name="base">
        <option value="riz">Riz</option>
        <option value="pates">Pâtes</option>
        <option value="quinoa">Quinoa</option>
      </select><br>

      <label>Ingrédients :</label><br>
      <input type="checkbox" name="ingredients" value="tomate"> Tomate
      <input type="checkbox" name="ingredients" value="avocat"> Avocat
      <input type="checkbox" name="ingredients" value="oignon"> Oignon<br>

      <label>Protéine :</label>
      <select name="proteine">
        <option value="poulet">Poulet</option>
        <option value="tofu">Tofu</option>
        <option value="poisson">Poisson</option>
      </select><br>

      <label>Sauce :</label>
      <select name="sauce">
        <option value="soja">Sauce soja</option>
        <option value="citron">Citron</option>
        <option value="epices">Épicée</option>
      </select><br><br>

      <button type="button" onclick="nextStep(2)">Étape suivante ➡️</button>
    </form>
  </section>

  <!-- ÉTAPE 3 : Commande -->
  <section id="form3" class="form-step">
    <h2>🛍️ Finalisez votre commande</h2>
    <form>
      <p><strong>Récapitulatif du plat :</strong></p>
      <!-- Ici, tu peux ajouter dynamiquement le résumé -->

      <label>Adresse de livraison : <input type="text" name="adresse" required></label><br>
      <label>Date de livraison : <input type="date" name="date" required></label><br><br>

      <label>Paiement :</label>
      <select name="paiement">
        <option value="cb">Carte Bancaire</option>
        <option value="paypal">PayPal</option>
      </select><br><br>

      <button type="submit">✅ Commander maintenant</button>
    </form>
  </section>

  <script>
    function nextStep(current) {
      document.getElementById('form' + current).classList.remove('active');
      document.getElementById('form' + (current + 1)).classList.add('active');
    }
  </script>

  <style>
    .form-step { display: none; padding: 20px; }
    .form-step.active { display: block; background: #f9f9f9; border-radius: 8px; margin: 20px; }
    body { font-family: sans-serif; background: #fff; padding: 30px; }
    button { background: #e91e63; color: white; padding: 10px 20px; border: none; border-radius: 5px; }
    h2 { color: #333; }
  </style>

</body>
</html>
