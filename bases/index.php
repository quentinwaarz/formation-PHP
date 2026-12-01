<?php
$jeux = ["Super Mario Odyssey", "Zelda Breath of the Wild", "Rayman Legends", "League of Legends"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes jeux</title>
</head>
<body>
  <h1>Mes jeux</h1>
  <ul>
    <?php foreach ($jeux as $jeu): ?>
      <li><?= htmlspecialchars($jeu) ?></li>
    <?php endforeach; ?>
  </ul>
  <p>Il y a <?= count($jeux) ?> jeux.</p>
</body>
</html>