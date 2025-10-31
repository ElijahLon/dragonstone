<?php
require_once __DIR__ . '/../public/inc/db.php';

$db = db();

$sql = "CREATE TABLE IF NOT EXISTS community_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($db->query($sql) === TRUE) {
    echo "Table community_posts created successfully.";
} else {
    echo "Error creating table: " . $db->error;
}
?>
