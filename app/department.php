<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['dept_id'])) {
    echo "No department specified.";
    exit;
}

$dept_id = $_GET['dept_id'];
$stmt = $pdo->prepare("SELECT department_name FROM departments WHERE id = ?");
$stmt->execute([$dept_id]);
$department = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$department) {
    echo "Department not found.";
    exit;
}
$dept_name = $department['department_name'];

// Get professors in this department.
$stmt = $pdo->prepare("
    SELECT p.id, p.first_name, p.last_name 
    FROM professors p 
    JOIN professor_departments pd ON p.id = pd.professor_id 
    WHERE pd.department_id = ?
");
$stmt->execute([$dept_id]);
$professors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($dept_name) ?> - Professors and Ratings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
      <div class="logo"></div>
      <h1>UIndyRateYourProfessor</h1>
  </header>
  <div class="container">
      <h2><?= htmlspecialchars($dept_name) ?> Professors</h2>
      <?php if (empty($professors)): ?>
          <p>No professors found for this department.</p>
      <?php else: ?>
          <?php foreach ($professors as $prof): ?>
              <h3><?= htmlspecialchars($prof['first_name'] . ' ' . $prof['last_name']) ?></h3>
              <?php
                  // Get overall ratings for the professor.
                  $stmt2 = $pdo->prepare("
                      SELECT r.rating, r.comment, u.email, r.created_at
                      FROM ratings r 
                      JOIN users u ON r.user_id = u.id 
                      WHERE r.professor_id = ?
                  ");
                  $stmt2->execute([$prof['id']]);
                  $ratings = $stmt2->fetchAll(PDO::FETCH_ASSOC);
              ?>
              <?php if (empty($ratings)): ?>
                  <p>No ratings available for this professor.</p>
              <?php else: ?>
                  <?php
                      $total = 0;
                      $count = 0;
                      foreach ($ratings as $r) {
                          $total += $r['rating'];
                          $count++;
                      }
                      $avg_rating = $count ? $total / $count : 0;
                  ?>
                  <p><strong>Average Rating:</strong> <?= number_format($avg_rating, 2) ?></p>
                  <h4>Ratings and Comments:</h4>
                  <ul>
                      <?php foreach ($ratings as $r): ?>
                          <li>
                              <strong>Rating:</strong> <?= htmlspecialchars($r['rating']) ?>
                              <?php if (!empty($r['comment'])): ?>
                                  – <em><?= htmlspecialchars($r['comment']) ?></em>
                              <?php endif; ?>
                              <?php if (!empty($r['email'])): ?>
                                  (by <?= htmlspecialchars($r['email']) ?>)
                              <?php endif; ?>
                              <?php if (!empty($r['created_at'])): ?>
                                  <br><small><?= htmlspecialchars($r['created_at']) ?></small>
                              <?php endif; ?>
                          </li>
                      <?php endforeach; ?>
                  </ul>
              <?php endif; ?>
              <hr>
          <?php endforeach; ?>
      <?php endif; ?>
      <p><a href="index.php">Back to Home</a> | <a href="logout.php">Logout</a></p>
  </div>
</body>
</html>
