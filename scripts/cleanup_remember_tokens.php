<?php
// Cleanup expired remember tokens. Run via CLI or web.
require_once __DIR__ . '/../public/inc/db.php';
$db = db();

$res = $db->query("DELETE FROM remember_tokens WHERE expires < NOW()");
if ($res === false) {
    $msg = "Error: " . $db->error;
} else {
    $msg = "Deleted " . $db->affected_rows . " expired tokens.";
}

if (php_sapi_name() === 'cli') {
    echo $msg . PHP_EOL;
} else {
    echo '<pre>' . htmlspecialchars($msg) . '</pre>';
}

?>
