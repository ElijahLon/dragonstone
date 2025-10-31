<?php
require_once __DIR__ . '/../public/inc/db.php';
$db = db();
$res = $db->query("SHOW CREATE TABLE users");
if (!$res) { echo "Query failed: " . $db->error . PHP_EOL; exit(1); }
$row = $res->fetch_assoc();
echo $row['Create Table'] . PHP_EOL;
?>