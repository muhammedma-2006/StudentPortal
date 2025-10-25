<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>College Portal - Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header class="card" style="padding:14px;">
      <div class="header-inner">
        <div class="brand"><a href="index.php">College Portal</a></div>
        <nav>
          <ul>
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="about.php">About</a></li>
            <?php if (!empty($_SESSION['loggedin'])): ?>
              <li><a href="dashboard.php">Dashboard</a></li>
              <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
              <li><a href="login.php">Login</a></li>
              <li><a href="register.php">Register</a></li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
    </header>

    <main class="main-grid" style="margin-top:20px;">
      <section class="card">
        <img src="images/banner.jpg" alt="College Banner" class="home-banner" onerror="this.style.display='none'">
        <h2 class="h3">Welcome to the Student Portal</h2>
        <p class="meta">Use your Student ID to register and view internal marks. If you are a new student please register first.</p>
        <hr style="margin:16px 0;">
        <p>Quick actions:</p>
        <div style="display:flex;gap:8px;margin-top:12px;">
          <?php if (!empty($_SESSION['loggedin'])): ?>
            <a class="btn" href="dashboard.php">Go to Dashboard</a>
            <a class="btn secondary" href="logout.php">Logout</a>
          <?php else: ?>
            <a class="btn" href="login.php">Login</a>
            <a class="btn secondary" href="register.php">Register</a>
          <?php endif; ?>
        </div>
      </section>

      <aside class="card">
        <h3 class="h3">Contacts</h3>
        <p><strong>HOD :</strong> Dr. Santosh Kumar<br><span class="meta">hod.cse@college.edu</span></p>
        <p><strong>Class Coordinator:</strong>Daleesha M Viswanathan<br><span class="meta">coordinator.2024@college.edu</span></p>
        <hr>
        <h4 style="margin:8px 0 6px 0">Notice</h4>
        <p class="meta">Marks for current semester will be uploaded soon. Contact admin for issues.</p>
      </aside>
    </main>

    <footer>
      <p>&copy; <?php echo date("Y"); ?> SOE CUSAT. All Rights Reserved.</p>
    </footer>
  </div>
</body>
</html>
