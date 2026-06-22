<?php
session_start();
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($username === '' && $email === '') {
        $error = "❌ Please enter username or email.";
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Please enter a valid email address.";
    } else {
        if ($username !== '' && $email !== '') {
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND email = ? LIMIT 1");
            $stmt->bind_param("ss", $username, $email);
        } elseif ($username !== '') {
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
            $stmt->bind_param("s", $username);
        } else {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->bind_param("s", $email);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if ($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: client_dashboard.php");
                exit();
            } else {
                $error = "❌ Invalid password.";
            }
        } else {
            $error = "❌ User account not found (check username/email).";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login - ARA BANK</title>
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
            font-size: 30px; 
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

        /* Big Input Fields */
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
            height: 55px; /* Large touch target */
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

        /* High-Impact Button */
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

        /* Mobile Adjustments */
        @media (max-width: 480px) {
            .login-box { padding: 40px 25px; }
            h2 { font-size: 24px; }
            .big-logo { width: 90px; height: 90px; }
        }
    </style>
</head>
<body>

<div class="login-box">
    <img src="logo.png" alt="ARA BANK" class="big-logo">
    
    <h2>ARA BANK</h2>
    <p class="subtitle">Secure Biometric Verification Portal</p>

    <?php if (isset($error)): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Username ID" autofocus>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="staff@arabank.com">
        </div>

        <div class="form-group">
            <label>Master Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-login">Authorize Access</button>
    </form>

    <div class="footer-link">
        <p>System update required? <a href="register.php">Register New Account</a></p>
    </div>
</div>



</body>
</html>