<?php
$pdo = new PDO("sqlite:" . __DIR__ . "/jeux.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$editeurs = $pdo->query("SELECT id, nom FROM editeur ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

$message = "";
$nom = trim($_POST["nom"] ?? "");
$annee = trim($_POST["annee"] ?? "");
$idEditeur = (int) ($_POST["id_editeur"] ?? 0);
$anneeOk = $annee !== "" && (int) $annee >= 1970 && (int) $annee <= 2100;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($nom === "" || !$anneeOk || $idEditeur === 0) {
        $message = "Le nom, une année entre 1970 et 2100 et un éditeur sont obligatoires.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO jeu (nom, annee_sortie, id_editeur) VALUES (:nom, :annee, :editeur)");
        $stmt->execute(["nom" => $nom, "annee" => (int) $annee, "editeur" => $idEditeur]);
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
  <form method="POST" action="ajouter.php">
    <input type="text" name="nom" placeholder="Nom du jeu">
    <input type="number" name="annee" placeholder="Année">
    <select name="id_editeur">
      <option value="">Éditeur</option>
      <?php foreach ($editeurs as $e): ?>
      <option value="<?= $e["id"] ?>"><?= htmlspecialchars($e["nom"]) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Ajouter</button>
  </form>
<?php if ($message !== ""): ?>
  <p><?= $message ?></p>
<?php endif; ?>
</body>
</html>