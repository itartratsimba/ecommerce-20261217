<?php
$path = __DIR__ . '/../data/shop.db';
if (!is_dir(__DIR__ . '/../data')) mkdir(__DIR__ . '/../data', 0775, true);
$db = new PDO('sqlite:' . $path);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec(file_get_contents(__DIR__ . '/../sql/schema.sql'));
echo "Base créée : {$path}" . PHP_EOL;
