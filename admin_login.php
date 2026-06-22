<?php 
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $staff_id = $_POST['staff_id'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND staff_id = ?");
    $stmt->bind_param("ss", $username, $staff_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $admin = $res->fetch_assoc();
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['staff_id'] = $admin['staff_id'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "❌ Incorrect password.";
        }
    } else {
        $error = "❌ Invalid staff ID or username.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Secure Access - ARA BANK</title>
    <style>
        :root {
            --bg-deep: #0b0f19;
            --card-dark: #151a2e;
            --neon-green: #00ffb3;
            --neon-red: #ff4e4e;
            --text-light: #e0e6ed;
        }

        body { 
            background-color: var(--bg-deep); 
            color: var(--text-light); 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            margin: 0; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Responsive Container */
        .login-box {
            background: var(--card-dark);
            padding: 50px 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            text-align: center;
            box-sizing: border-box;
        }

        /* Big Hero Logo */
        .big-logo {
            width: 120px;
            height: 120px;
            margin-bottom: 25px;
            filter: drop-shadow(0 0 15px rgba(0, 255, 179, 0.3));
            object-fit: contain;
        }

        h2 { 
            margin: 0 0 10px 0; 
            font-size: 28px; 
            color: var(--neon-green);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .subtitle { color: #888; font-size: 14px; margin-bottom: 35px; }

        /* Error Box Styling */
        .error-msg {
            background: rgba(255, 78, 78, 0.1);
            color: var(--neon-red);
            padding: 15px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 78, 78, 0.3);
            font-weight: 500;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Form Groups */
        .form-group { text-align: left; margin-bottom: 20px; }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-size: 12px;
            font-weight: bold;
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input {
            width: 100%;
            height: 55px;
            background: #0b0f19;
            border: 1px solid #2c3350;
            border-radius: 12px;
            padding: 0 20px;
            color: white;
            font-size: 16px;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--neon-green);
            box-shadow: 0 0 15px rgba(0, 255, 179, 0.15);
        }

        /* Password Wrapper for Eye Icon */
        .password-wrapper { position: relative; }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 20px;
            color: #555;
        }

        /* Admin Action Button */
        .btn-login {
            width: 100%;
            height: 60px;
            background: var(--neon-green);
            color: #0d0221;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 255, 179, 0.4);
            background: #00d49b;
        }

        .footer-link { margin-top: 30px; font-size: 14px; color: #888; }
        .footer-link a { color: var(--neon-green); text-decoration: none; font-weight: bold; }

        @media (max-width: 480px) {
            .login-box { padding: 40px 25px; }
            h2 { font-size: 24px; }
            .big-logo { width: 90px; height: 90px; }
        }
    </style>
</head>
<body>

<div class="login-box">
    <img src="logo.png?v=2" alt="ARA BANK" class="big-logo">
    
    <h2>Admin Access</h2>
    <p class="subtitle">Forensic Forensic Verification System</p>

    <?php if (isset($error)): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Staff Username</label>
            <input type="text" name="username" placeholder="Enter admin username" required autofocus>
        </div>

        <div class="form-group">
            <label>Official Staff ID</label>
            <input type="text" name="staff_id" placeholder="e.g. ARA234" required>
        </div>

        <div class="form-group">
            <label>Master Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" placeholder="••••••••" required>
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>
        </div>

        <button type="submit" name="admin_login" class="btn-login">Authorize Admin</button>
    </form>

    <div class="footer-link">
        <p>Not a forensic staff member? <a href="login.php">User Portal</a></p>
    </div>
</div>

<script>
function togglePassword() {
    const pwd = document.getElementById("password");
    pwd.type = (pwd.type === "password") ? "text" : "password";
}
</script>

</body>
</html>