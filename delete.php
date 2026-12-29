<?php
require 'config.php';
checkLogin();

$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM route_records WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
?>
