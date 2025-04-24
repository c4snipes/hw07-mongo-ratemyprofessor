<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$ratingId = $_GET['id'] ?? '';

if (!$ratingId) {
    header("Location: dashboard.php");
    exit;
}

// Verify the rating belongs to this user.
$stmt = $pdo->prepare("SELECT user_id FROM ratings WHERE id = ?");
$stmt->execute([$ratingId]);
$rating = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rating || $rating['user_id'] != $userId) {
    header("Location: dashboard.php");
    exit;
}

// Update the rating record by deleting the comment.
$stmt = $pdo->prepare("UPDATE ratings SET comment = NULL WHERE id = ?");
$stmt->execute([$ratingId]);

header("Location: dashboard.php");
exit;
?>
