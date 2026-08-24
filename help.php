<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Help & Support | Royal Bank</title>

<style>
*{
    box-sizing:border-box;
    font-family:"Segoe UI", Roboto, Arial, sans-serif;
}

body{
    margin:0;
    background:#f4f6fa;
    color:#1f2933;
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
    height:300px;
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
    max-width:1050px;
    margin:-60px auto 80px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border-radius:22px;
    box-shadow:0 30px 70px rgba(0,0,0,.15);
    padding:60px;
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

/* ===== FAQ CARDS ===== */
.faq{
    margin-bottom:25px;
    padding:28px;
    background: rgba(255,255,255,0.12);
    border-radius:18px;
    border-left:4px solid #5EB934;
    transition:all .35s ease;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
}

.faq:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 40px rgba(94,185,52,.25);
}

/* FAQ Heading */
.faq h3{
    margin:0 0 10px;
    font-size:20px;
    background: linear-gradient(90deg, #2563eb, #d4af37);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* FAQ Text */
.faq p{
    margin:0;
    font-size:16px;
    color:#4b5563;
    line-height:1.8;
}

/* Small accent dot */
.faq::before{
    content:"";
    display:block;
    width:10px;
    height:10px;
    background:#d4af37;
    border-radius:50%;
    margin-bottom:12px;
    box-shadow:0 0 12px rgba(212,175,55,.6);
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

<!-- BACK BUTTON -->
<a href="index.php" class="back-btn">← Back </a>

<!-- HERO -->
<div class="hero">
    <div>
        <h1>Help & Support</h1>
        <p>Your questions answered with clarity and speed</p>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-card">

    <h2 class="section-title">Royal Bank Help</h2>
    <div class="title-line"></div>

    <div class="faq">
        <h3>How do I access my account?</h3>
        <p>
            Log in using your registered email and password from the secure login page.
            Always ensure you protect your credentials.
        </p>
    </div>

    <div class="faq">
        <h3>Why is my transaction pending?</h3>
        <p>
            Transactions above a certain limit require manual verification by the branch
            manager for security reasons.
        </p>
    </div>

    <div class="faq">
        <h3>How can I apply for a loan?</h3>
        <p>
            Navigate to the Loans section after logging in and submit a loan application
            based on your eligibility.
        </p>
    </div>

    <div class="faq">
        <h3>Need more assistance?</h3>
        <p>
            Contact our customer support team or visit your nearest Royal Bank branch
            for personalized help.
        </p>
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
