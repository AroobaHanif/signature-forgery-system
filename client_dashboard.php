<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ARA BANK</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>
    <style>
        /* Base Styling - Keeping everything same as your code */
        * { box-sizing: border-box; }
        body { 
            background-color: #0e1323; 
            color: white; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .logo-header { 
            background-color: #151a2e; 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #1c223a;
        }
        .logo-container { display: flex; align-items: center; }
        .logo-image { width: 40px; margin-right: 15px; }
        .btn-logout { 
            background: #ff4e4e; color: white; padding: 8px 18px; border-radius: 6px; 
            text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s;
        }
        .btn-logout:hover { background: #d43f3f; }

        .main-wrapper { 
            flex: 1; padding: 40px 20px; max-width: 1200px; margin: 0 auto; width: 100%;
        }

        .welcome-section { text-align: center; margin-bottom: 50px; }
        .welcome-section h2 { font-size: clamp(24px, 5vw, 36px); margin: 0; }
        .text-muted { color: #888; margin-top: 10px; }

        /* GRID UPDATE: Now fits 3 items better */
        .dashboard-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
            gap: 30px; 
            justify-content: center;
        }

        .menu-card { 
            background-color: #1c223a; padding: 40px 30px; border-radius: 15px; 
            text-align: center; text-decoration: none; color: white;
            border: 1px solid #2c2f45; transition: border-color 0.3s;
            display: flex; flex-direction: column; align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .menu-card:hover { border-color: #00ffb3; }

        .icon { font-size: 50px; margin-bottom: 20px; display: block; }
        
        .card-btn {
            margin-top: auto; width: 100%; padding: 12px; border-radius: 8px;
            font-weight: bold; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s;
        }
        .btn-setup { background: #00ffb3; color: #000; }
        .btn-verify { background: rgba(255, 78, 78, 0.1); color: #ff4e4e; border: 1px solid #ff4e4e; }
        
        /* NEW STATUS BUTTON STYLE */
        .btn-status { background: rgba(157, 78, 221, 0.1); color: #9d4edd; border: 1px solid #9d4edd; }
        .menu-card:hover .btn-status { background: #9d4edd; color: white; }

        .menu-card:hover .btn-setup { background: #00d49b; box-shadow: 0 0 15px rgba(0, 255, 179, 0.4); }
        .menu-card:hover .btn-verify { background: #ff4e4e; color: white; }

        @media (max-width: 480px) {
            .logo-header h1 { font-size: 16px; }
            .main-wrapper { padding: 20px 10px; }
        }
    </style>
</head>
<body>

<header class="logo-header">
    <div class="logo-container">
        <img src="logo.png" class="logo-image" alt="Logo">
        <h1 style="margin:0; font-size: 20px;">ARA BANK <span style="font-size:12px; color:#00ffb3; margin-left:10px;">Client Portal</span></h1>
    </div>
    <a href="logout.php" class="btn-logout">Logout</a>
</header>

<div class="main-wrapper">
    <div class="welcome-section">
        <h2>Welcome back, <span style="color:#00ffb3"><?php echo htmlspecialchars($username); ?></span></h2>
        <p class="text-muted">Security Status: <span style="color:#00ffb3">Encrypted</span></p>
    </div>

    <div class="dashboard-grid">
        <a href="upload_reference.php" class="menu-card" data-tilt>
            <span class="icon">🆔</span>
            <h3 style="color:#00ffb3; margin:0 0 15px 0;">Digital ID Setup</h3>
            <p class="text-muted" style="margin-bottom: 25px;">Provide signature references to secure your account biometrics.</p>
            <div class="card-btn btn-setup">Setup Now</div>
        </a>

        <a href="upload_verify.php" class="menu-card" data-tilt>
            <span class="icon" style="filter: drop-shadow(0 0 10px rgba(255,78,78,0.3));">🔍</span>
            <h3 style="color:#ff4e4e; margin:0 0 15px 0;">Verify Document</h3>
            <p class="text-muted" style="margin-bottom: 25px;">Upload a suspicious check or document for instant AI analysis.</p>
            <div class="card-btn btn-verify">Analyze Now</div>
        </a>

        <a href="view_results.php" class="menu-card" data-tilt>
            <span class="icon" style="filter: drop-shadow(0 0 10px rgba(157,78,221,0.3));">📋</span>
            <h3 style="color:#9d4edd; margin:0 0 15px 0;">Verification Status</h3>
            <p class="text-muted" style="margin-bottom: 25px;">View final decisions from Forensic Admins and download reports.</p>
            <div class="card-btn btn-status">Check Results</div>
        </a>
    </div>
</div>

<script>
    VanillaTilt.init(document.querySelectorAll(".menu-card"), {
        max: 10, speed: 400, glare: true, "max-glare": 0.3, scale: 1.05 
    });
</script>
</body>
</html>