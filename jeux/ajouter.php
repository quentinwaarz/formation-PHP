<?php
$pdo = new PDO("sqlite:" . __DIR__ . "/jeux.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = "";
$nom = trim($_POST["nom"] ?? "");
$annee = trim($_POST["annee"] ?? "");
$anneeOk = $annee !== "" && (int) $annee >= 1970 && (int) $annee <= 2100;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($nom === "" || !$anneeOk) {
        $message = "Le nom et une année entre 1970 et 2100 sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO jeu (nom, annee_sortie, id_editeur) VALUES (:nom, :annee, 1)");
        $stmt->execute(["nom" => $nom, "annee" => (int) $annee]);
        header("Location: ajouter.php?ok=1");
        exit;
    }
}

if (isset($_GET["ok"])) {
    $message = "Jeu ajouté.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter un jeu</title></head>
<body>
  <h1>Ajouter un jeu</h1>
  <form method="POST">
    <input type="text" name="nom" placeholder="Nom du jeu">
    <input type="number" name="annee" placeholder="Année">
    <button type="submit">Ajouter</button>
  </form>
<?php if ($message !== ""): ?>
  <p><?= $message ?></p>
<?php endif; ?>
</body>
</html>