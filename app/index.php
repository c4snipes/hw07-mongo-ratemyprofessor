<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Query to get department stats using overall professor ratings.
$sql = "
SELECT d.id,
       d.department_name,
       COUNT(r.id) AS num_ratings,
       AVG(r.rating) AS avg_rating
FROM departments d
LEFT JOIN professor_departments pd ON d.id = pd.department_id
LEFT JOIN ratings r ON pd.professor_id = r.professor_id
GROUP BY d.id
ORDER BY d.department_name
";
$stmt = $pdo->query($sql);
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Home - UIndyRateYourProfessor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
      <div class="logo"></div>
      <h1>UIndyRateYourProfessor</h1>
  </header>
  <div class="container">
      <h2>Department Stats</h2>
      <table>
          <tr>
              <th>Department</th>
              <th># Ratings</th>
              <th>Average Rating</th>
          </tr>
          <?php foreach ($departments as $dept): ?>
          <tr>
              <td>
                  <a href="department.php?dept_id=<?= htmlspecialchars($dept['id']) ?>">
                      <?= htmlspecialchars($dept['department_name']) ?>
                  </a>
              </td>
              <td><?= (int)$dept['num_ratings'] ?></td>
              <td><?= $dept['avg_rating'] ? number_format($dept['avg_rating'], 2) : 'N/A' ?></td>
          </tr>
          <?php endforeach; ?>
      </table>
      <p>
          <a href="rate.php">Rate a Professor</a> | 
          <a href="dashboard.php">Dashboard</a> | 
          <a href="logout.php">Logout</a>
      </p>
  </div>
</body>
</html>
