<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - College Portal</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Modern Blue Theme styles (style.css) */
        :root{
        --bg: #f4f7fb;
        --card: #ffffff;
        --primary: #0d6efd;
        --primary-dark: #0b5ed7;
        --muted: #6c757d;
        --radius: 12px;
        --shadow: 0 6px 20px rgba(13,110,253,0.08);
        --success: #198754;
        --danger: #dc3545;
        --max-width: 1100px;
        --gap: 1rem;
        --glass: rgba(255,255,255,0.6);
        }

        *{box-sizing:border-box}
        html,body{height:100%}
        body{
        margin:0;
        font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;
        background: linear-gradient(180deg,var(--bg),#eef4ff);
        color:#1b1b1b;
        -webkit-font-smoothing:antialiased;
        -moz-osx-font-smoothing:grayscale;
        line-height:1.5;
        }

        /* layout container */
        .container{
        max-width:var(--max-width);
        margin:24px auto;
        padding:0 20px;
        }

        /* header */
        header{
        background: linear-gradient(90deg,var(--primary),var(--primary-dark));
        
        padding:18px 0;
        border-radius: 14px;
        box-shadow: 0 8px 30px rgba(13,110,253,0.12);
        }
        .header-inner{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:20px;
        }
        .brand a{
        color:var(--primary);
        text-decoration:none;
        font-weight:700;
        font-size:1.25rem;
        letter-spacing:0.2px;
        }
        nav ul{list-style:none;margin:0;padding:0;display:flex;gap:12px;align-items:center}
        nav a{
        text-decoration:none;
        padding:8px 12px;
        border-radius:8px;
        font-weight:600;
        transition: background 0.18s, transform 0.12s;
        }
        nav a:hover{background:rgba(255,255,255,0.08); transform:translateY(-1px)}
        nav a.active{background:rgba(255,255,255,0.14)}

        /* Developer Team Cards - Glassmorphism Style */
        .dev-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 2rem;
        }
        .dev-card {
            background: var(--bg);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .dev-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.2);
        }
        .dev-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid var(--primary); /* primary blue */
        }
        .dev-card h3 {
            margin: 10px 0 5px;
            color:var(--primary);
        }
        .dev-card p {
            margin: 5px 0;
            font-size: 0.95rem;
            color: #333;
        }
    </style>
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

        <div class="container">
            <h2>Meet Our Developers</h2>
            <p>Our talented team of students behind the College Portal project.</p>

            <div class="dev-container">
                <?php
                // Placeholder developer data
                $developers = [
                    ["name"=>"MUHAMMED M A","role"=>"Full Stack Developer","id"=>"24101003","photo"=>"./images/Muhammed M A.jpg"],
                    ["name"=>"MUHAMMED RAMZIN","role"=>"Frontend Developer","id"=>"24101925","photo"=>"./images/Ramzin.jpg"],
                    ["name"=>"MUHAMMED DANISH","role"=>"Backend Developer","id"=>"24101353","photo"=>"./images/Danish.png"],
                    ["name"=>"MOHAMMAD SWALIH","role"=>"UI/UX Designer","id"=>"24100532","photo"=>"./images/Swalih.jpg"],
                    ["name"=>"MUHAMMED DILSHAN","role"=>"Full Stack Developer","id"=>"24101461","photo"=>"./images/DILSHAN.png"],
                    ["name"=>"MOHAMMAD SHANU","role"=>"Backend Developer","id"=>"24102687","photo"=>"./images/Shanu.jpg"],
                    ["name"=>"MOHAMMAD SANISH","role"=>"Frontend Developer","id"=>"24101112","photo"=>"./images/Sanish.jpg"],
                ];

                foreach($developers as $dev): ?>
                    <div class="dev-card">
                        <img src="<?php echo $dev['photo']; ?>" alt="<?php echo $dev['name']; ?>">
                        <h3><?php echo $dev['name']; ?></h3>
                        <p><strong>Role:</strong> <?php echo $dev['role']; ?></p>
                        <p><strong>Student ID:</strong> <?php echo $dev['id']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <footer>
            <div class="container">
                <p>&copy; 2025 SOE CUSAT. All Rights Reserved.</p>
            </div>
        </footer>
    </div>    
</body>
</html>
