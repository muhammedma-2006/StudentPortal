<?php
session_start();
require_once 'db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // trim inputs
    $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // basic server-side validation
    if ($student_id === '' || $email === '' || $password === '' || $confirm_password === '') {
        $message = "All fields are required.";
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = 'error';
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = 'error';
    } else {
        try {
            // 1. confirm student id exists in students table
            $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = :id LIMIT 1");
            $stmt->execute([':id' => $student_id]);
            $student = $stmt->fetch();

            if (!$student) {
                $message = "Student ID not found. Please contact administration.";
                $message_type = 'error';
            } else {
                // 2. ensure not already registered
                if (!empty($student['password'])) {
                    $message = "This Student ID is already registered. Please login.";
                    $message_type = 'error';
                } else {
                    // 3. ensure email is not used by another student (exclude this student record)
                    $stmt2 = $conn->prepare("SELECT student_id FROM students WHERE email = :email AND student_id != :id LIMIT 1");
                    $stmt2->execute([':email' => $email, ':id' => $student_id]);
                    if ($stmt2->fetch()) {
                        $message = "This email is already in use by another account.";
                        $message_type = 'error';
                    } else {
                        // 4. update student record with hashed password and email
                        $hashed = password_hash($password, PASSWORD_DEFAULT);
                        $upd = $conn->prepare("UPDATE students SET email = :email, password = :pass WHERE student_id = :id");
                        $ok = $upd->execute([':email' => $email, ':pass' => $hashed, ':id' => $student_id]);
                        if ($ok) {
                            $message = "Registration successful! Redirecting to login...";
                            $message_type = 'success';
                            header("Refresh:2; url=login.php");
                            exit;
                        } else {
                            $message = "Registration failed. Try again later.";
                            $message_type = 'error';
                        }
                    }
                }
            }
        } catch (PDOException $e) {
            // do not expose DB error in production
            $message = "Server error. Please try again later.";
            $message_type = 'error';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register - College Portal</title>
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
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php" class="active">Register</a></li>
          </ul>
        </nav>
      </div>
    </header>

    <main style="margin-top:20px">
      <section class="card form-container">
        <h2 class="h3">Create account</h2>

        <?php if ($message): ?>
          <div class="message <?php echo $message_type === 'error' ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <form method="post" action="register.php" id="registerForm" novalidate>
          <div class="form-group">
            <label for="student_id">Student ID</label>
            <input id="student_id" name="student_id" type="text" required>
          </div>
          <div class="form-group">
            <label for="email">College Email</label>
            <input id="email" name="email" type="email" required>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="6" required>
          </div>
          <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="6" required>
          </div>

          <button class="btn" type="submit">Register</button>
          <div class="link">Already have an account? <a href="login.php">Login here</a></div>
        </form>
      </section>
    </main>

    <footer>
      <p>&copy; <?php echo date('Y'); ?> SOE CUSAT.</p>
    </footer>
  </div>

  <script>
  // client-side check for quick UX (server still authoritative)
  document.getElementById('registerForm').addEventListener('submit', function(e){
    const p = document.getElementById('password').value;
    const c = document.getElementById('confirm_password').value;
    if(p !== c){
      e.preventDefault();
      alert('Passwords do not match.');
    }
  });
  </script>
</body>
</html>
