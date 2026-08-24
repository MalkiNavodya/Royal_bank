<?php
require 'config.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT * FROM Users WHERE Email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "Email is already registered.";
    }

    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Insert user as Customer
        $stmt = $pdo->prepare("INSERT INTO Users (Username, Email, PasswordHash, Role, Status) VALUES (?, ?, ?, 'Customer', 'Active')");
        $stmt->execute([$username, $email, $passwordHash]);

        $user_id = $pdo->lastInsertId();

        // Optional: create empty customer profile
        $stmt = $pdo->prepare("INSERT INTO CustomerProfile (UserID, FullName, Phone, Address, BranchID) VALUES (?, ?, '', '', NULL)");
        $stmt->execute([$user_id, $username]);

        // Auto-login
        $_SESSION['user_id'] = $user_id;
        $_SESSION['role'] = 'Customer';
        header("Location: customer/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Bank - Customer Registration</title>
<style>
* { box-sizing: border-box; margin:0; padding:0; font-family: 'Roboto', sans-serif; }
body, html {
    height: 100%;
    background: url('assets/images/5.jpg') no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

/* Container */
.register-container {
    width: 800px;
    max-width: 95%;
    height: 500px;
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
}

/* Panels */
.left-panel, .right-panel {
    width: 50%;
    height: 100%;
    position: absolute;
    top: 0;
    transition: all 0.5s ease;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
}

/* LEFT PANEL with background image + green overlay */
.left-panel {
    left: 0;
    color: #161616;      /* Text color */
    z-index: 1;
    font-weight: bold;   /* Make text bold */
    text-align: center;  /* Center the text */
    font-size: 1.5rem;   /* Optional: increase size for visibility */

    /* Image + green overlay */
    background: linear-gradient(rgba(200, 243, 222, 0.26), rgba(226, 240, 233, 0.54)),
                url('assets/images/11.jpg') no-repeat center center/cover;
    background-size: cover;
}

/* RIGHT PANEL */
.right-panel {
    right:0;
    background: rgba(255,255,255,0.35);
    color: #000;
    z-index:2;
    font-weight: bold;
}

/* Glass Card */
.glass-card {
    width: 95%;
    max-width: 400px;
    padding: 40px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 15px 50px rgba(0,0,0,0.15);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255,255,255,0.25);
    position: relative;
    z-index:3;
}

.glass-card h2 {
    margin-bottom: 25px;
    color: #1c4d2e;
    font-size: 2rem;
    font-weight: bold;
}

.glass-card input {
    width: 100%;
    padding: 12px 15px;
    margin: 10px 0;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 10px;
    outline: none;
    background: rgba(255,255,255,0.35);
    color: #000;
    font-size: 1rem;
}

.glass-card button {
    width: 100%;
    padding: 14px;
    margin-top: 20px;
    background: #1c4d2e;
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: bold;
    transition: transform 0.2s ease, background 0.2s ease;
}
.glass-card button:hover {
    transform: scale(1.05);
    background: #2bb673;
}

.glass-card p { margin-top: 15px; font-size: 1rem; }
.glass-card a { color: #2c9864; font-weight: bold; text-decoration: none; }
.glass-card a:hover { text-decoration: underline; }

.error { color: red; margin-bottom: 12px; font-weight: bold; }
</style>
</head>
<body>

<div class="register-container" id="registerContainer">
    <div class="left-panel" id="leftPanel">
        <h2>Join Us!</h2>
        <p>Create your account easily</p>
    </div>
    <div class="right-panel" id="rightPanel">
        <div class="glass-card">
            <h2>Customer Registration</h2>
            <?php if(!empty($errors)) {
                foreach($errors as $err) {
                    echo "<p class='error'>$err</p>";
                }
            } ?>
            <form method="post" action="">
                <input type="text" name="username" placeholder="Full Name" required><br>
                <input type="email" name="email" placeholder="Email" required><br>
                <input type="password" name="password" placeholder="Password" required><br>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
                <button type="submit">Register</button>
            </form>
            <p>Already registered? <a href="login.php">Login here</a></p>
        </div>
    </div>
</div>

<script>
// Cross-swap effect
const left = document.getElementById('leftPanel');
const right = document.getElementById('rightPanel');
const container = document.getElementById('registerContainer');

container.addEventListener('mousemove', e => {
    const rect = container.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const half = rect.width / 2;

    if(x < half){
        left.style.left = '50%';
        right.style.right = '50%';
    } else {
        left.style.left = '0';
        right.style.right = '0';
    }
});

container.addEventListener('mouseleave', () => {
    left.style.left = '0';
    right.style.right = '0';
});
</script>

</body>
</html>
