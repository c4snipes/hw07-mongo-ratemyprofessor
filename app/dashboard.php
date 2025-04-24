<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Fetch the user's email.
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$email = $user['email'] ?? '';

// Fetch user's ratings with professor details.
$sql = "
SELECT r.id, r.rating, r.comment, p.first_name, p.last_name, r.created_at
FROM ratings r
JOIN professors p ON r.professor_id = p.id
WHERE r.user_id = ?
ORDER BY r.created_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$userId]);
$ratings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate aggregated stats for the user.
$stmt = $pdo->prepare("SELECT COUNT(*) AS total, AVG(rating) AS avg_rating FROM ratings WHERE user_id = ?");
$stmt->execute([$userId]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - UIndyRateYourProfessor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo"></div>
        <h1>User Dashboard</h1>
    </header>
    <div class="container">
        <p>
            <a href="index.php">Home</a> | 
            <a href="logout.php">Logout</a>
        </p>
        <!-- Display the user's email -->
        <p><strong>Logged in as:</strong> <?= htmlspecialchars($email) ?></p>
        
        <h2>Your Ratings</h2>
        <?php if(empty($ratings)): ?>
            <p>You haven't rated any professors yet.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Professor</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                <?php foreach($ratings as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name']) ?></td>
                    <td><?= htmlspecialchars($r['rating']) ?></td>
                    <td>
                        <?php if (!empty($r['comment'])): ?>
                            <?= htmlspecialchars($r['comment']) ?>
                        <?php else: ?>
                            <em>No comment</em>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($r['created_at']) ?></td>
                    <td>
                        <?php if (!empty($r['comment'])): ?>
                            <a href="delete_comment.php?id=<?= $r['id'] ?>" onclick="return confirm('Are you sure you want to delete only your comment?');">Delete Comment</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
        
        <h2>Your Review Stats</h2>
        <p>Total Ratings: <?= htmlspecialchars($stats['total']) ?></p>
        <p>Average Rating: <?= $stats['avg_rating'] ? number_format($stats['avg_rating'], 2) : 'N/A' ?></p>
    </div>
</body>
</html>
