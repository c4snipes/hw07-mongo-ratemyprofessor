<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'db.php';
require_once 'input_validation.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$error = '';
$success = '';

// Process form submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $professorId = $_POST['professor_id'] ?? '';
    $rating      = $_POST['rating'] ?? '';
    $comment     = sanitizeInput($_POST['comment'] ?? '');
    
    if (!isNotEmpty($professorId) || !isNotEmpty($rating)) {
        $error = "Please select a professor and provide a rating.";
    } elseif (!isValidRating($rating)) {
        $error = "Rating must be an integer between 1 and 5.";
    } else {
        // Check if the student has already rated this professor.
        $stmt = $pdo->prepare("SELECT id FROM ratings WHERE user_id = ? AND professor_id = ?");
        $stmt->execute([$userId, $professorId]);
        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            $error = "You have already rated this professor.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO ratings (user_id, professor_id, rating, comment) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, $professorId, $rating, $comment]);
            $success = "Your rating has been submitted.";
        }
    }
}

// Fetch all professors that the user hasn't rated.
$stmt = $pdo->prepare("SELECT * FROM professors WHERE id NOT IN (SELECT professor_id FROM ratings WHERE user_id = ?)");
$stmt->execute([$userId]);
$professors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Rate a Professor - UIndyRateYourProfessor</title>
  <link rel="stylesheet" href="style.css">
  <script>
    // Functions for interactive star rating preview.
    function showStarPreview(message) {
        document.getElementById('starPreview').innerText = message;
    }
    function clearStarPreview() {
        document.getElementById('starPreview').innerText = '';
    }
  </script>
</head>
<body>
  <header>
      <div class="logo"></div>
      <h1>UIndyRateYourProfessor</h1>
  </header>
  <div class="container">
      <h2>Rate a Professor</h2>
      <p>
          <a href="index.php">Home</a> | 
          <a href="dashboard.php">Dashboard</a> | 
          <a href="logout.php">Logout</a>
      </p>
      <?php if (!empty($error)): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
          <p class="success"><?= htmlspecialchars($success) ?></p>
      <?php endif; ?>
      <?php if (empty($professors)): ?>
          <p>You have rated all professors.</p>
      <?php else: ?>
      <form action="rate.php" method="POST">
          <label for="professor_id">Select Professor:</label><br>
          <select name="professor_id" id="professor_id" required>
              <option value="">--Select a Professor--</option>
              <?php foreach ($professors as $prof): ?>
                  <option value="<?= htmlspecialchars($prof['id']) ?>">
                      <?= htmlspecialchars($prof['first_name'] . ' ' . $prof['last_name']) ?>
                  </option>
              <?php endforeach; ?>
          </select>
          <br><br>
          
          <label for="rating">Rating:</label><br>
          <div class="star-rating">
              <!-- 5-star system -->
              <input type="radio" id="star5" name="rating" value="5" required
                onmouseover="showStarPreview('5 = Excellent')" onmouseout="clearStarPreview()">
              <label for="star5" title="5 = Excellent">★</label>
              <input type="radio" id="star4" name="rating" value="4"
                onmouseover="showStarPreview('4 = Very Good')" onmouseout="clearStarPreview()">
              <label for="star4" title="4 = Very Good">★</label>
              <input type="radio" id="star3" name="rating" value="3"
                onmouseover="showStarPreview('3 = Average')" onmouseout="clearStarPreview()">
              <label for="star3" title="3 = Average">★</label>
              <input type="radio" id="star2" name="rating" value="2"
                onmouseover="showStarPreview('2 = Poor')" onmouseout="clearStarPreview()">
              <label for="star2" title="2 = Poor">★</label>
              <input type="radio" id="star1" name="rating" value="1"
                onmouseover="showStarPreview('1 = Awful')" onmouseout="clearStarPreview()">
              <label for="star1" title="1 = Awful">★</label>
          </div>
          <span id="starPreview"></span>
          <br><br>
          
          <label for="comment">Comment:</label><br>
          <textarea name="comment" id="comment" rows="4" cols="50"></textarea><br><br>
          
          <button type="submit">Submit Rating</button>
      </form>
      <?php endif; ?>
  </div>
</body>
</html>
