<?php
session_start();
require_once 'db.php';

if (!empty($_SESSION['loggedin'])) {
    header('Location: dashboard.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
    $password = $_POST['password'] ?? '';

    if ($student_id === '' || $password === '') {
        $message = 'Student ID and password are required.';
    } else {
        try {
            $stmt = $conn->prepare("SELECT student_id, name, password FROM students WHERE student_id = :id LIMIT 1");
            $stmt->execute([':id' => $student_id]);
            $student = $stmt->fetch();

            if ($student && !empty($student['password']) && password_verify($password, $student['password'])) {
                // login success
                session_regenerate_id(true);
                $_SESSION['loggedin'] = true;
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['name'] = $student['name'] ?? '';
                header('Location: dashboard.php');
                exit;
            } else {
                // generic message to avoid user enumeration
                $message = 'Invalid Student ID or password.';
            }
        } catch (PDOException $e) {
            $message = 'Server error. Please try later.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - College Portal</title>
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
            <li><a href="login.php" class="active">Login</a></li>
            <li><a href="register.php">Register</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main style="margin-top:20px;">
      <section class="card form-container">
        <h2 class="h3">Student Login</h2>

        <?php if ($message): ?>
          <div class="message error"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form action="login.php" method="post" novalidate>
          <div class="form-group">
            <label for="student_id">Student ID</label>
            <input id="student_id" name="student_id" type="text" required>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
          </div>
          <button class="btn" type="submit">Login</button>
          <div class="link">Don't have an account? <a href="register.php">Register</a></div>
        </form>
      </section>
    </main>

    <footer>
      <p>&copy; <?php echo date('Y'); ?> SOE CUSAT.</p>
    </footer>
  </div>
</body>
</html>
