<?php
// Migration helper: ensure `users` table has columns used by the registration/login flows
// and create `remember_tokens` table if missing.
// Run from CLI: c:\xampp\php\php.exe scripts\migrate_users_table.php
// Or visit in browser: http://localhost/dragonstone/scripts/migrate_users_table.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../public/inc/db.php';
$db = db();

function col_exists($db, $table, $col) {
    $sql = "SELECT COUNT(*) as c FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='". $db->real_escape_string($table) . "' AND COLUMN_NAME='" . $db->real_escape_string($col) . "'";
    $r = $db->query($sql);
    if (!$r) return false;
    $row = $r->fetch_assoc();
    return ((int)$row['c']) > 0;
}

$results = [];

$columns = [
    'phone' => "ALTER TABLE users ADD COLUMN phone VARCHAR(20) UNIQUE",
    'login_attempts' => "ALTER TABLE users ADD COLUMN login_attempts INT DEFAULT 0",
    'last_attempt' => "ALTER TABLE users ADD COLUMN last_attempt TIMESTAMP NULL",
];

foreach ($columns as $col => $stmt) {
    if (col_exists($db, 'users', $col)) {
        $results[] = "Column `$col` already exists, skipping.";
        continue;
    }
    try {
        $db->query($stmt);
        if ($db->errno) {
            $results[] = "Failed to add `$col`: (" . $db->errno . ") " . $db->error;
        } else {
            $results[] = "Added column `$col`.";
        }
    } catch (Exception $e) {
        $results[] = "Exception while adding `$col`: " . $e->getMessage();
    }
}

// Create remember_tokens table if missing. Detect users PK column name and reference it.
$pk_col = null;
$pkRes = $db->query("SHOW KEYS FROM users WHERE Key_name = 'PRIMARY'");
if ($pkRes) {
    $pkRow = $pkRes->fetch_assoc();
    if ($pkRow && !empty($pkRow['Column_name'])) {
        $pk_col = $pkRow['Column_name'];
    }
}

if (!$pk_col) {
    // fallback to 'id'
    $pk_col = 'id';
}

$create_remember = <<<SQL
CREATE TABLE IF NOT EXISTS remember_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token VARCHAR(128) UNIQUE NOT NULL,
  expires DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;

try {
    $db->query($create_remember);
    if ($db->errno) {
        $results[] = "Failed to create remember_tokens: (" . $db->errno . ") " . $db->error;
    } else {
        // Try to add FK referencing the detected PK if possible
        $fk_sql = "ALTER TABLE remember_tokens ADD CONSTRAINT fk_remember_user FOREIGN KEY (user_id) REFERENCES users(`" . $db->real_escape_string($pk_col) . "`) ON DELETE CASCADE";
        $db->query($fk_sql);
        if ($db->errno) {
            $results[] = "remember_tokens created but FK not added: (" . $db->errno . ") " . $db->error;
        } else {
            $results[] = "remember_tokens table ensured (created if missing) and FK added referencing users.$pk_col.";
        }
    }
} catch (Exception $e) {
    $results[] = "Exception while creating remember_tokens: " . $e->getMessage();
}

// Report
header_remove();
if (php_sapi_name() === 'cli') {
    foreach ($results as $r) echo $r . PHP_EOL;
} else {
    echo '<pre>' . htmlspecialchars(implode("\n", $results)) . '</pre>';
}

?>
