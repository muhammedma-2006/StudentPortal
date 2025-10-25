<?php
session_start();
require_once 'db.php';

if (empty($_SESSION['loggedin']) || empty($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['name'] ?? 'Student';
$marks = [];
$error_message = '';

try {
    $stmt = $conn->prepare("SELECT subject_name, internal_1, internal_2, assignment, attendance FROM marks WHERE student_id = :id ORDER BY subject_name");
    $stmt->execute([':id' => $student_id]);
    $marks = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Unable to fetch marks right now.";
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard - College Portal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header class="card" style="padding:12px;">
      <div class="header-inner">
        <div class="brand"><a href="index.php">College Portal</a></div>
        <nav>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main style="margin-top:20px;">
      <section class="card">
        <h2 class="h3">Welcome, <?php echo htmlspecialchars($student_name); ?>!</h2>
        <p class="meta">Student ID: <?php echo htmlspecialchars($student_id); ?></p>

        <h3 style="margin-top:16px;">Internal Marks Report</h3>

        <?php if ($error_message): ?>
          <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php elseif (empty($marks)): ?>
          <div class="message">No marks uploaded yet for your account.</div>
        <?php else: ?>
          <table class="marks-table">
            <thead>
              <tr>
                <th>Subject</th>
                <th>1st Internal (Max 30)</th>
                <th>2nd Internal (Max 30)</th>
                <th>Total (Max 50)</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($marks as $m): 
                // compute total: avg of internals + assignment + attendance
                $i1 = floatval($m['internal_1']);
                $i2 = floatval($m['internal_2']);
                $avg_internal = ($i1 + $i2) / 2.0;
                $assignment = floatval($m['assignment']);
                $attendance = floatval($m['attendance']);
                $total = round($avg_internal + $assignment + $attendance, 2);
              ?>
                <tr>
                  <td><?php echo htmlspecialchars($m['subject_name']); ?></td>
                  <td style="text-align:center;"><?php echo htmlspecialchars($m['internal_1']); ?></td>
                  <td style="text-align:center;"><?php echo htmlspecialchars($m['internal_2']); ?></td>
                  <td style="text-align:center;"><strong><?php echo htmlspecialchars($total); ?></strong></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </section>
    </main>

    <footer>
      <p>&copy; <?php echo date('Y'); ?> SOE CUSAT.</p>
    </footer>
  </div>
</body>
</html>
