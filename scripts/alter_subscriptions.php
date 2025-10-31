<?php
require_once 'public/inc/db.php';

$db = db();

try {
    $db->query('ALTER TABLE subscriptions ADD COLUMN plan VARCHAR(50)');
} catch (Exception $e) {
    // Column might already exist
}

try {
    $db->query('ALTER TABLE subscriptions ADD COLUMN transaction_ref VARCHAR(255)');
} catch (Exception $e) {
    // Column might already exist
}

echo 'Columns added successfully';
?>
