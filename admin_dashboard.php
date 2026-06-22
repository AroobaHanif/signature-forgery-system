<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo "<h3 style='color:white;'>Access Denied. Please <a href='admin_login.php' style='color:#00ffb3;'>log in</a> as admin.</h3>";
    exit();
}
$admin_username = $_SESSION['admin_username'] ?? 'Bank Staff';

// === GET REAL STATS FROM DATABASE ===
$total = $conn->query("SELECT COUNT(*) as c FROM signature_records WHERE doc_type='test'")->fetch_assoc()['c'];
$genuine = $conn->query("SELECT COUNT(*) as c FROM signature_records WHERE (verification_result='Genuine' OR verification_result='Verified') AND doc_type='test'")->fetch_assoc()['c'];
$forged = $conn->query("SELECT COUNT(*) as c FROM signature_records WHERE (verification_result='Forged' OR verification_result='Fake') AND doc_type='test'")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM signature_records WHERE verification_result='Pending' AND doc_type='test'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ARA BANK</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-deep: #0b0f19;
            --card-dark: #151a2e;
            --neon-green: #00ffb3;
            --neon-red: #ff4e4e;
            --neon-yellow: #ffbb00;
            --text-light: #e0e6ed;
        }

        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: var(--bg-deep); color: var(--text-light); }

        /* Sidebar & Navigation */
        .sidebar { width: 240px; background-color: var(--card-dark); height: 100vh; position: fixed; top: 0; left: 0; padding-top: 30px; border-right: 1px solid #2c3350; transition: 0.3s; z-index: 1000; }
        .logo { display: flex; align-items: center; padding: 0 20px; margin-bottom: 30px; }
        .logo-image { width: 40px; height: 40px; margin-right: 10px; }
        .sidebar a { display: block; padding: 15px 25px; color: #cfcfcf; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background-color: #1c223a; color: var(--neon-green); border-left: 4px solid var(--neon-green); }

        /* Main Content */
        .main-content { margin-left: 240px; padding: 40px; transition: 0.3s; }

        /* Stats Cards - Clickable */
        .dashboard-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .card-link { text-decoration: none; color: inherit; }
        .card { background-color: var(--card-dark); padding: 25px; border-radius: 12px; text-align: center; border: 1px solid #2c3350; transition: 0.3s; cursor: pointer; }
        .card:hover { transform: translateY(-5px); border-color: var(--neon-green); }
        .card .number { font-size: 32px; font-weight: bold; margin-top: 10px; }

        /* Mobile Hamburger */
        .menu-btn { display: none; position: fixed; top: 20px; right: 20px; background: var(--card-dark); color: white; border: 1px solid var(--neon-green); padding: 10px; border-radius: 5px; z-index: 1100; cursor: pointer; }

        /* Device Compatibility / Responsiveness */
        @media (max-width: 992px) {
            .sidebar { left: -240px; }
            .sidebar.active { left: 0; }
            .main-content { margin-left: 0; padding: 20px; padding-top: 80px; }
            .menu-btn { display: block; }
        }

        .chart-box { background: var(--card-dark); padding: 20px; border-radius: 12px; border: 1px solid #2c3350; max-width: 500px; margin: 0 auto; }
        .c-gen { color: var(--neon-green); }
        .c-forg { color: var(--neon-red); }
        .c-pen { color: var(--neon-yellow); }
    </style>
</head>
<body>

<button class="menu-btn" onclick="toggleSidebar()">☰ Menu</button>

<div class="sidebar" id="sidebar">
    <div class="logo">
        <img src="logo.png" alt="Logo" class="logo-image">
        <h1 style="font-size: 20px; margin: 0;">ARA BANK</h1>
    </div>
    <div style="padding: 0 20px; margin-bottom: 20px; font-size: 12px; color: var(--neon-green);">Admin: <?php echo $admin_username; ?></div>
    <a href="admin_dashboard.php" class="active">📊 Dashboard</a>
    <a href="verify_signature.php">🔍 Verify Signatures</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main-content">
    <h2 style="border-bottom: 1px solid #333; padding-bottom: 15px;">Forensic Overview</h2>

    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Cases</h3>
            <div class="number"><?php echo $total; ?></div>
        </div>
        <a href="verify_signature.php?filter=Genuine" class="card-link">
            <div class="card" style="border-bottom: 4px solid var(--neon-green);">
                <h3>Genuine</h3>
                <div class="number c-gen"><?php echo $genuine; ?></div>
            </div>
        </a>
        <a href="verify_signature.php?filter=Forged" class="card-link">
            <div class="card" style="border-bottom: 4px solid var(--neon-red);">
                <h3>Forged</h3>
                <div class="number c-forg"><?php echo $forged; ?></div>
            </div>
        </a>
        <a href="verify_signature.php?filter=Pending" class="card-link">
            <div class="card" style="border-bottom: 4px solid var(--neon-yellow);">
                <h3>Pending</h3>
                <div class="number c-pen"><?php echo $pending; ?></div>
            </div>
        </a>
    </div>

    <div class="chart-box">
        <canvas id="signatureChart"></canvas>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    const ctx = document.getElementById('signatureChart');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Genuine', 'Forged', 'Pending'],
            datasets: [{
                data: [<?php echo "$genuine, $forged, $pending"; ?>],
                backgroundColor: ['#00ffb3', '#ff4e4e', '#ffbb00'],
                borderColor: '#151a2e',
                borderWidth: 5
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom', labels: { color: 'white' } } }
        }
    });
</script>
</body>
</html>