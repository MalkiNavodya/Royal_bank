<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | Royal Bank</title>

<style>
*{
    box-sizing:border-box;
    font-family:"Segoe UI", Roboto, Arial, sans-serif;
}

body{
    margin:0;
    background:#f4f6fa;
    color:#1f2933;
    overflow-x:hidden;
}

/* ===== BACK BUTTON ===== */
.back-btn{
    display:inline-block;
    margin:20px 0 10px 10%;
    padding:10px 22px;
    border-radius:30px;
    background: linear-gradient(90deg,#2563EB,#1e40af);
    color:#fff;
    font-weight:bold;
    text-decoration:none;
    transition:.3s;
    font-size:14px;
}
.back-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(37,99,235,.4);
}

/* ===== HERO ===== */
.hero{
    height:320px;
    background:
        linear-gradient(rgba(5,20,40,.75), rgba(5,20,40,.75)),
        url("assets/images/5.jpg") center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#fff;
}

.hero h1{
    font-size:42px;
    margin-bottom:8px;
}

.hero p{
    font-size:16px;
    opacity:.9;
}

/* ===== MAIN CARD ===== */
.main-card{
    position: relative; /* for coin animation */
    max-width:1050px;
    margin:-80px auto 80px;
    background:#fff;
    border-radius:22px;
    box-shadow:0 30px 70px rgba(0,0,0,.15);
    padding:60px;
    overflow:hidden;
}

/* ===== SECTION TITLE ===== */
.section-title{
    text-align:center;
    font-size:36px;
    margin-bottom:10px;
    background:linear-gradient(90deg,#d4af37,#5EB934);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.title-line{
    width:120px;
    height:4px;
    background:linear-gradient(90deg,#5EB934,#d4af37);
    margin:0 auto 35px;
    border-radius:4px;
}

/* ===== TEXT ===== */
.main-card p{
    font-size:17px;
    line-height:1.9;
    color:#4b5563;
    max-width:900px;
    margin:0 auto 30px;
    text-align:center;
}

/* ===== VALUES GRID ===== */
.values{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:30px;
    margin-top:45px;
}

/* ===== VALUE CARD ===== */
.card{
    padding:32px;
    border-radius:18px;
    border-top:4px solid #5EB934;
    background:#f9fafb;
    transition:all .35s ease;
    text-align:center;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 18px 40px rgba(0,0,0,.15);
    border-top-color:#d4af37;
}

.card h3{
    margin-bottom:12px;
    font-size:20px;
    background:linear-gradient(90deg,#2563eb,#d4af37);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.card p{
    font-size:15px;
    line-height:1.7;
    color:#6b7280;
    margin:0;
}

/* ===== STATS ===== */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:30px;
    margin-top:60px;
}

.stat{
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    padding:35px;
    border-radius:18px;
    text-align:center;
}

.stat h2{
    font-size:36px;
    margin:0 0 8px;
}

.stat span{
    font-size:14px;
    opacity:.9;
}

/* ===== FLOATING MONEY ANIMATION (background) ===== */
.money-animation {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    overflow: hidden;
    z-index: 9999;
}

.bill {
    position: absolute;
    font-size: 24px;
    opacity: 0.7;
    animation: floatMoney 10s linear infinite;
}

.bill:nth-child(1) { left: 10%; animation-duration: 8s; animation-delay: 0s; }
.bill:nth-child(2) { left: 30%; animation-duration: 12s; animation-delay: 2s; }
.bill:nth-child(3) { left: 50%; animation-duration: 10s; animation-delay: 4s; }
.bill:nth-child(4) { left: 70%; animation-duration:14s; animation-delay: 1s; }
.bill:nth-child(5) { left: 90%; animation-duration: 11s; animation-delay: 3s; }

@keyframes floatMoney {
    0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
    10% { opacity: 0.7; }
    100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
}

/* ===== TOP LEFT COIN ON CARD ===== */
.coin-cluster {
    position: absolute;
    top: 15px;
    left: 15px;
}

.coin-cluster img {
    width: 60px;
    height: 60px;
    animation: floatCoin 3s ease-in-out infinite alternate;
}

@keyframes floatCoin {
    0% { transform: translate(0, 0) rotate(0deg); }
    50% { transform: translate(5px, -5px) rotate(15deg); }
    100% { transform: translate(-5px, 5px) rotate(-15deg); }
}

/* ===== FOOTER ===== */
footer{
    background:#0b1b32;
    color:#d1d5db;
    padding:45px 10%;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:30px;
}

footer h4{
    color:#fff;
    margin-bottom:15px;
}

footer p, footer a{
    font-size:14px;
    color:#d1d5db;
    text-decoration:none;
    display:block;
    margin-bottom:8px;
}

.copyright{
    text-align:center;
    margin-top:30px;
    font-size:13px;
    opacity:.7;
}
</style>
</head>

<body>

<!-- FLOATING MONEY ANIMATION -->
<div class="money-animation">
    <span class="bill">💵</span>
    <span class="bill">💰</span>
    <span class="bill">💵</span>
    <span class="bill">💸</span>
    <span class="bill">💰</span>
</div>

<!-- BACK BUTTON -->
<a href="index.php" class="back-btn">← Back </a>

<!-- HERO -->
<div class="hero">
    <div>
        <h1>About Us</h1>
        <p>Building trust through secure and innovative banking</p>
    </div>
</div>

<!-- CONTENT -->
<div class="main-card">

    <!-- TOP LEFT COIN CLUSTER -->
    <div class="coin-cluster">
        <img src="assets/images/coin.jpg" alt="coin">
    </div>

    <h2 class="section-title">Royal Bank</h2>
    <div class="title-line"></div>

    <p>
        Royal Bank is a modern digital banking institution committed to
        delivering secure, transparent, and customer-focused financial services.
        By combining advanced technology with strong banking principles,
        we help individuals and businesses grow with confidence.
    </p>

    <div class="values">
        <div class="card">
            <h3>Our Mission</h3>
            <p>
                To simplify banking through secure digital solutions that
                empower customers at every stage of their financial journey.
            </p>
        </div>

        <div class="card">
            <h3>Our Vision</h3>
            <p>
                To become the most trusted digital bank,
                recognized for innovation, reliability, and service excellence.
            </p>
        </div>

        <div class="card">
            <h3>Our Values</h3>
            <p>
                Integrity, innovation, accountability, and an
                unwavering commitment to customer success.
            </p>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="stat">
            <h2>25+</h2>
            <span>Years of Experience</span>
        </div>
        <div class="stat">
            <h2>500K+</h2>
            <span>Happy Customers</span>
        </div>
        <div class="stat">
            <h2>120+</h2>
            <span>Branches Nationwide</span>
        </div>
    </div>

</div>

<!-- FOOTER -->
<footer>
    <div class="footer-grid">
        <div>
            <h4>Royal Bank</h4>
            <p>Trusted digital banking solutions.</p>
        </div>
        <div>
            <h4>Support</h4>
            <a href="#">Help Center</a>
            <a href="#">Contact Us</a>
        </div>
        <div>
            <h4>Legal</h4>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
        </div>
    </div>

    <div class="copyright">
        © 2026 Royal Bank. All rights reserved.
    </div>
</footer>

</body>
</html>
