<?php
if (!defined('BASE_PATH')) {
    require_once dirname(__DIR__, 3) . '/app/Core/bootstrap.php';
}

$db = getDatabaseConnection();
$slug = $_GET['slug'] ?? '';

header('Content-Type: application/json; charset=utf-8');

if (!$db) {
    echo json_encode([]);
    exit;
}

if ($slug) {
    $stmt = $db->prepare("SELECT * FROM pages WHERE slug = ?");
    $stmt->execute([$slug]);
    $page = $stmt->fetch();
    echo json_encode($page, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([]);
}
?>
