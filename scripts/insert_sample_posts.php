<?php
require_once __DIR__ . '/../public/inc/db.php';

$db = db();

$posts = [
    [1, 'Welcome to the DragonStone Community Hub! Excited to share thoughts on sustainable fashion.'],
    [2, 'Just received my eco-friendly bamboo shirt. The quality is amazing!'],
    [3, 'Does anyone have tips for reducing carbon footprint in daily life?'],
    [4, 'Loving the new wool products. So soft and ethical.'],
    [5, 'What are your favorite sustainable brands besides DragonStone?']
];

$stmt = $db->prepare("INSERT INTO community_posts (user_id, message) VALUES (?, ?)");

foreach ($posts as $post) {
    $stmt->bind_param('is', $post[0], $post[1]);
    $stmt->execute();
}

echo "Sample posts inserted successfully.";
?>
