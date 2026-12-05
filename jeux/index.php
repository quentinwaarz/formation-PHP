<?php
$pdo = new PDO("sqlite:" . __DIR__ . "/jeux.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$editeur = $_GET["editeur"] ?? "";

$stmt = $pdo->prepare("
  SELECT jeu.nom AS jeu, jeu.annee_sortie, editeur.nom AS editeur, plateforme.nom AS plateforme, jeu.id AS id_jeu
  FROM jeu
  JOIN editeur ON jeu.id_editeur = editeur.id
  LEFT JOIN jeu_plateforme ON jeu.id = jeu_plateforme.id_jeu
  LEFT JOIN plateforme ON plateforme.id = jeu_plateforme.id_plateforme
  WHERE editeur.nom LIKE :editeur
  ORDER BY jeu.nom
");
$stmt->execute(["editeur" => "%" . $editeur . "%"]);
$jeux = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Mes jeux</title></head>
<body>
    <h1>Mes jeux</h1>
    <form method="GET">
        <input type="text" name="editeur" placeholder="Nintendo">
        <button type="submit">Chercher</button>
    </form>
    <p>Tu as cherché : <?= htmlspecialchars($_GET["editeur"] ?? "") ?></p>
  <table border="1">
  <tr><th>Jeu</th><th>Année</th><th>Éditeur</th><th>Plateforme</th><th>Action</th></tr>
  <?php foreach ($jeux as $j): ?>
    <tr>
      <td><?= htmlspecialchars($j["jeu"]) ?></td>
      <td><?= $j["annee_sortie"] ?></td>
      <td><?= htmlspecialchars($j["editeur"]) ?></td>
      <td><?= htmlspecialchars($j["plateforme"] ?? "Non renseignée") ?></td>
      <td><a href="modifier.php?id=<?=$j["id_jeu"] ?>">Modifier</a></td>

    </tr>
  <?php endforeach; ?>
</table>
    <?php if ($editeur !== "" && count($jeux) === 0): ?>
        <p>Aucun jeu trouvé.</p>
    <?php endif; ?>
</body>
</html>