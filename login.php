<?php
require 'config.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM Users WHERE Email = ? AND Status='Active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['PasswordHash'])) {
        $_SESSION['user_id'] = $user['UserID'];
        $_SESSION['role'] = $user['Role'];

        switch($user['Role']) {
            case 'Customer':
                header("Location: customer/dashboard.php");
                break;
            case 'Teller':
                header("Location: teller/dashboard.php");
                break;
            case 'BranchManager':
                header("Location: branch_manager/dashboard.php");
                break;
            case 'SuperAdmin':
                header("Location: admin/dashboard.php");
                break;
            default:
                $errors[] = "Role not recognized.";
        }
        exit();
    } else {
        $errors[] = "Invalid email or password, or account inactive.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Bank - Login</title>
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

/* Login container */
.login-container {
    width: 700px;
    max-width: 90%;
    height: 450px;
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
    border-radius: 0;
}

/* LEFT PANEL with image + green overlay */
.left-panel {
    left: 0;
    z-index: 1;
    color: #fff;
    font-weight: bold;
    text-align: center;

    /* Background image + green overlay */
    background: 
        linear-gradient(rgba(67, 71, 69, 0.5), rgba(222, 232, 227, 0.5)),
        url('assets/images/11.jpg') no-repeat center center/cover;
    background-size: cover;
}

.left-panel h2 {
    font-size: 2rem;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
}

.left-panel p {
    font-size: 1.2rem;
    text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
}

/* RIGHT PANEL */
.right-panel {
    right: 0;
    z-index: 2;
    background: rgba(255,255,255,0.3);
    color: #000;
}

/* Login Box */
.login-box {
    width: 90%;
    max-width: 300px;
    padding: 30px;
    background: rgba(255,255,255,0.15);
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.3);
    position: relative;
    z-index: 3;
}

.login-box h2 { 
    margin-bottom: 20px; 
    color: #07ff87; 
    font-weight: bold;
}

.login-box input {
    width: 100%;
    padding: 10px 12px;
    margin: 8px 0;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 8px;
    outline: none;
    background: rgba(255,255,255,0.3);
    color: #000;
}

.login-box button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: #7af77a;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
    transition: transform 0.2s ease, background 0.2s ease;
}
.login-box button:hover { 
    transform: scale(1.05); 
    background: #2bb673;
}

.login-box p { margin-top: 12px; font-size: 0.9rem; }
.login-box a { color: #36d463; text-decoration: none; font-weight: bold; }
.login-box a:hover { text-decoration: underline; }

.error { color: red; margin-bottom: 10px; font-weight: bold; }
</style>
</head>
<body>

<div class="login-container" id="loginContainer">
    <div class="left-panel" id="leftPanel">
        <h2>Welcome Back!</h2>
        <p>Login with your personal info</p>
    </div>
    <div class="right-panel" id="rightPanel">
        <div class="login-box">
            <h2>Login</h2>
            <?php if(!empty($errors)) {
                foreach($errors as $err) {
                    echo "<p class='error'>$err</p>";
                }
            } ?>
            <form method="post" action="">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <p>Not registered? <a href="register.php">Register here</a></p>
        </div>
    </div>
</div>

<script>
const left = document.getElementById('leftPanel');
const right = document.getElementById('rightPanel');
const container = document.getElementById('loginContainer');

container.addEventListener('mousemove', e => {
    const rect = container.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const half = rect.width / 2;

    if(x < half){
        // Cursor on LEFT → swap panels
        left.style.left = '50%';
        right.style.right = '50%';
    } else {
        // Cursor on RIGHT → default positions
        left.style.left = '0';
        right.style.right = '0';
    }
});

// Reset on leave
container.addEventListener('mouseleave', () => {
    left.style.left = '0';
    right.style.right = '0';
});
</script>

</body>
</html>
