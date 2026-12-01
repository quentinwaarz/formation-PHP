<?php
$prenom = "inconnu";
if (isset($_GET["prenom"])) {
    $prenom = htmlspecialchars($_GET["prenom"]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Formulaire</title></head>
<body>
  <form method="GET">
    <input type="text" name="prenom" placeholder="Ton prénom">
    <button type="submit">Envoyer</button>
  </form>
  <p>Bonjour <?= $prenom ?> !</p>
</body>
</html>