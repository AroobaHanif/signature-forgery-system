<?php 
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    try {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password']; 
        $full_name = trim($_POST['full_name']);
        $cnic = trim($_POST['cnic']);
        $phone = trim($_POST['phone']);
        $profile_picture = ''; 

        // 1. Check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "❌ Email already registered.";
        } else {
            // 2. Encrypt Password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 3. Insert User
            $sql = "INSERT INTO users (username, email, password, full_name, cnic, phone, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $username, $email, $hashed_password, $full_name, $cnic, $phone, $profile_picture);
            
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                $_SESSION['username'] = $username;
                echo "<script>alert('✅ Registration Successful!'); window.location.href='client_dashboard.php';</script>";
                exit();
            }
        }
    } catch (mysqli_sql_exception $e) {
        $error = "❌ DATABASE ERROR: " . $e->getMessage();
    } catch (Exception $e) {
        $error = "❌ SYSTEM ERROR: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join ARA BANK - Secure Registration</title>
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
            font-family: 'Segoe UI', system-ui, sans-serif; 
            margin: 0; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 550px; /* Slightly wider for registration */
            box-sizing: border-box;
        }

        .register-box {
            background: var(--card-dark);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            box-sizing: border-box;
        }

        .big-logo {
            display: block;
            width: 80px;
            margin: 0 auto 20px;
            filter: drop-shadow(0 0 10px var(--neon-green));
        }

        h2 { 
            text-align: center;
            margin: 0 0 10px 0; 
            font-size: 26px; 
            color: var(--neon-green);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        p.subtitle { text-align: center; color: #888; font-size: 14px; margin-bottom: 30px; }

        .form-group { margin-bottom: 20px; text-align: left; }
        
        /* Two-column layout on desktop, one-column on mobile */
        .flex-row { display: flex; gap: 15px; }
        .flex-row .form-group { flex: 1; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: bold;
            color: #aaa;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            height: 48px;
            background: #0b0f19;
            border: 1px solid #2c3350;
            border-radius: 10px;
            padding: 0 15px;
            color: white;
            font-size: 15px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--neon-green);
            box-shadow: 0 0 10px rgba(0, 255, 179, 0.2);
        }

        .btn-register {
            width: 100%;
            height: 55px;
            background: var(--neon-green);
            color: #000;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
            text-transform: uppercase;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px var(--neon-green);
        }

        .error-msg {
            background: rgba(255, 78, 78, 0.1);
            color: var(--neon-red);
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            border: 1px solid var(--neon-red);
            text-align: center;
        }

        .footer-links {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: #888;
        }

        .footer-links a { color: var(--neon-green); text-decoration: none; font-weight: bold; }

        @media (max-width: 600px) {
            .flex-row { flex-direction: column; gap: 0; }
            .register-box { padding: 30px 20px; }
            h2 { font-size: 22px; }
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-box">
        <img src="logo.png" alt="ARA BANK" class="big-logo">
        <h2>Open Portal Account</h2>
        <p class="subtitle">Join our secure forensic biometric network</p>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="John Doe" required>
            </div>

            <div class="flex-row">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="john_doe1" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="john@example.com" required>
                </div>
            </div>

            <div class="flex-row">
                <div class="form-group">
                    <label>CNIC Number</label>
                    <input type="text" name="cnic" placeholder="12345-1234567-1" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="+92-300-1234567" required>
                </div>
            </div>

            <div class="form-group">
                <label>Create Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" name="register" class="btn-register">Complete Registration</button>
        </form>

        <div class="footer-links">
            <p>Already have an account? <a href="login.php">Login Access</a></p>
        </div>
    </div>
</div>



</body>
</html>