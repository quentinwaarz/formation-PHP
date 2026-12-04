<?php
$pdo = new PDO("sqlite:" . __DIR__ . "/jeux.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) ($_POST["id_jeu"] ?? 0);
    if ($id === 0) {
        $message = "Choisis un jeu à supprimer.";
    } else {
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM jeu_plateforme WHERE id_jeu = :id")->execute(["id" => $id]);
        $pdo->prepare("DELETE FROM jeu WHERE id = :id")->execute(["id" => $id]);
        $pdo->commit();
        header("Location: supprimer.php?ok=1");
        exit;
    }
}

if (isset($_GET["ok"])) {
    $message = "Jeu supprimé.";
}

$jeux = $pdo->query("SELECT id, nom, annee_sortie FROM jeu ORDER BY nom, id")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Supprimer un jeu</title></head>
<body>
  <h1>Supprimer un jeu</h1>
  <form method="POST" action="supprimer.php" onsubmit="return confirm('Supprimer ce jeu définitivement ?');">
    <select name="id_jeu">
      <option value="">Jeu</option>
      <?php foreach ($jeux as $j): ?>
      <option value="<?= $j["id"] ?>"><?= $j["id"] ?>. <?= htmlspecialchars($j["nom"]) ?> (<?= $j["annee_sortie"] ?>)</option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Supprimer</button>
  </form>
<?php if ($message !== ""): ?>
  <p><?= $message ?></p>
<?php endif; ?>
</body>
</html>