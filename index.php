<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Bank</title>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto&display=swap" rel="stylesheet">
<style>
/* ===== BASE ===== */
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Roboto', sans-serif;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: url('assets/images/5.jpg') no-repeat center center/cover;
    color: #fff;
    overflow: hidden;
    position: relative;
}

/* ===== ROUND LOGO ===== */
.logo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
    border: 3px solid #FFD700;
    box-shadow: 0 4px 15px rgba(0,0,0,0.4);
}

/* ===== BIG BUBBLES ===== */
.bubble {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    pointer-events: none;
    animation: floatAll 20s linear infinite;
}

@keyframes floatAll {
    0% { transform: translate(0px, 0px); }
    25% { transform: translate(100px, -150px); }
    50% { transform: translate(-200px, -50px); }
    75% { transform: translate(150px, 100px); }
    100% { transform: translate(0px, 0px); }
}

/* ===== COINS ===== */
.coin {
    position: absolute;
    font-size: 2rem;
    animation: floatCoins linear infinite;
    pointer-events: none;
}

@keyframes floatCoins {
    0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(-50px) rotate(360deg); opacity: 0; }
}

/* ===== GLASS CARD ===== */
.glass-card {
    position: relative;
    width: 90%;
    max-width: 800px;
    padding: 60px 40px;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(15px);
    border-radius: 30px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,0.6);
    z-index: 1;
}

/* ===== HEADING ===== */
.glass-card h1 {
    font-family: 'Montserrat', sans-serif;
    font-size: 3rem;
    color: #FFD700;
    margin-bottom: 20px;
}

/* ===== TEXT ===== */
.glass-card p {
    font-size: 1.1rem;
    color: #f0f0f0;
    margin-bottom: 40px;
    line-height: 1.6;
}

/* ===== BUTTONS ===== */
.btn {
    display: inline-block;
    padding: 16px 36px;
    margin: 10px;
    font-weight: bold;
    border-radius: 50px;
    text-decoration: none;
    color: #fff;
    font-size: 1rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-login { background: #3A86FF; }
.btn-login:hover { background: #5EB934; transform: scale(1.05); }

.btn-register { background: #FFD700; color: #000; }
.btn-register:hover { background: #5EB934; color: #fff; transform: scale(1.05); }

/* ===== LINKS ===== */
.links { margin-top: 30px; }
.links a {
    color: #3A86FF;
    text-decoration: none;
    margin: 0 14px;
    font-weight: bold;
    font-size: 1rem;
    transition: color 0.3s ease, transform 0.3s ease;
}
.links a:hover { color: #FFD700; transform: scale(1.1); }
</style>
</head>
<body>

<div class="glass-card">
    <!-- Round Logo -->
    <img src="assets/images/logo.png" alt="Royal Bank Logo" class="logo">

    <h1>Welcome to Royal Bank</h1>
    <p>Your trusted digital banking partner. Manage your accounts, transfer funds, and stay financially secure — all in one place.</p>

    <?php if(!isset($_SESSION['user_id'])): ?>
        <a href="login.php" class="btn btn-login">Login</a>
        <a href="register.php" class="btn btn-register">Register</a>
    <?php else: ?>
        <a href="logout.php" class="btn btn-login">Logout</a>
    <?php endif; ?>

    <div class="links">
        <a href="about.php">About Us</a>
        <a href="help.php">Help</a>
        <a href="contact.php">Contact</a>
    </div>
</div>

<script>
// ===== BIG BUBBLES =====
const bubbleCount = 15;
for(let i=0;i<bubbleCount;i++){
    const bubble = document.createElement('div');
    bubble.classList.add('bubble');
    const size = Math.random()*80 + 60 + 'px';
    bubble.style.width = size;
    bubble.style.height = size;
    bubble.style.left = Math.random()*100 + 'vw';
    bubble.style.top = Math.random()*100 + 'vh';
    bubble.style.animationDuration = (Math.random()*15 + 15) + 's';
    bubble.style.animationDelay = Math.random()*10 + 's';
    document.body.appendChild(bubble);
}

// ===== COINS =====
const coinCount = 15;
const coinEmojis = ['💰','🪙','💸'];
for(let i=0;i<coinCount;i++){
    const coin = document.createElement('div');
    coin.classList.add('coin');
    coin.innerText = coinEmojis[Math.floor(Math.random()*coinEmojis.length)];
    coin.style.left = Math.random()*100 + 'vw';
    coin.style.animationDuration = (Math.random()*6 + 4) + 's';
    coin.style.animationDelay = Math.random()*5 + 's';
    document.body.appendChild(coin);
}
</script>

</body>
</html>
