<?php
$pdo = new PDO("sqlite:" . __DIR__ . "/jeux.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $annee = (int) ($_POST["annee"] ?? 0);
    $editeur = (int) ($_POST["id_editeur"] ?? 0);

    if ($nom === "" || $annee < 1970 || $annee > 2100) {
        $erreur = "Données invalides.";
    } else {
        $stmt = $pdo->prepare("UPDATE jeu SET nom = :nom, annee_sortie = :annee, id_editeur = :editeur WHERE id = :id");
        $stmt->execute(["nom" => $nom, "annee" => $annee, "editeur" => $editeur, "id" => $id]);
        header("Location: index.php");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT id, nom, annee_sortie, id_editeur FROM jeu WHERE id = :id");
$stmt->execute(["id" => $id]);
$jeu = $stmt->fetch(PDO::FETCH_ASSOC);

if ($jeu === false) {
    echo "Jeu introuvable.";
    exit;
}

$editeurs = $pdo->query("SELECT id, nom FROM editeur ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier un jeu</title></head>
<body>
  <h1>Modifier un jeu</h1>
    <?php if ($erreur !== ""): ?><p><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
  <form method="POST" action="modifier.php">
    <input type="hidden" name="id" value="<?= $jeu["id"] ?>">
    <input type="text" name="nom" value="<?= htmlspecialchars($jeu["nom"]) ?>">
    <input type="number" name="annee" value="<?= $jeu["annee_sortie"] ?>">
    <select name="id_editeur">
      <?php foreach ($editeurs as $e): ?>
      <option value="<?= $e["id"] ?>" <?= (int) $e["id"] === (int) $jeu["id_editeur"] ? "selected" : "" ?>>
        <?= htmlspecialchars($e["nom"]) ?>
      </option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Enregistrer</button>
  </form>
</body>
</html>