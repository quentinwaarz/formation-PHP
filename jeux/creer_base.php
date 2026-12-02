<?php
$pdo = new PDO("sqlite:" . __DIR__ . "/jeux.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$script = file_get_contents(__DIR__ . "/../../SQL/jeux_video.sql");
$pdo->exec($script);

echo "Base créée.\n";