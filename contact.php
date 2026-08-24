<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us | Royal Bank</title>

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
    margin:20px 0 0 10%;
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
    background:linear-gradient(rgba(5,20,40,.75),rgba(5,20,40,.75)),
               url("assets/images/5.jpg") center/cover;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:#fff;
}

.hero h1{
    font-size:42px;
    margin-bottom:10px;
}

.hero p{
    font-size:16px;
    opacity:.9;
}

/* ===== MAIN CARD ===== */
.main-card{
    max-width:1100px;
    margin:-80px auto 60px;
    background:#fff;
    border-radius:20px;
    display:grid;
    grid-template-columns:1fr 1.2fr;
    box-shadow:0 30px 70px rgba(0,0,0,.15);
    overflow:hidden;
}

/* LEFT SIDE */
.contact-info{
    padding:45px;
    background:#f8fafc;
}

.contact-info h2{
    margin-bottom:10px;
}

.contact-info p{
    font-size:14px;
    color:#6b7280;
    margin-bottom:30px;
}

.info-box{
    display:flex;
    align-items:flex-start;
    margin-bottom:22px;
}

.icon{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#e0ecff;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-right:15px;
    font-size:18px;
}

.info-box h4{
    margin:0;
    font-size:15px;
}

.info-box span{
    font-size:14px;
    color:#6b7280;
}

/* SOCIAL */
.social{
    margin-top:30px;
}

.social a{
    display:inline-block;
    margin-right:10px;
    width:38px;
    height:38px;
    background:#e0ecff;
    color:#1d4ed8;
    text-align:center;
    line-height:38px;
    border-radius:50%;
    text-decoration:none;
}

/* RIGHT SIDE FORM */
.form-area{
    padding:45px;
}

.form-area h2{
    margin-bottom:25px;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
    margin-bottom:15px;
}

input, textarea{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #d1d5db;
    font-size:14px;
}

textarea{
    height:90px;
    resize:none;
}

button{
    margin-top:15px;
    padding:12px;
    width:100%;
    border:none;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    background:linear-gradient(90deg,#2563eb,#1e40af);
    color:#fff;
    cursor:pointer;
}

/* ===== MAP ===== */
.map{
    width:100%;
    height:320px;
    margin-bottom:60px;
}

iframe{
    width:100%;
    height:100%;
    border:0;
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
        <h1>Contact Us</h1>
        <p>Royal Bank is ready to provide the right solution for your needs</p>
    </div>
</div>

<!-- CONTACT CARD -->
<div class="main-card">

    <!-- LEFT -->
    <div class="contact-info">
        <h2>Get in touch</h2>
        <p>We are here to assist you with any banking related inquiries.</p>

        <div class="info-box">
            <div class="icon">📍</div>
            <div>
                <h4>Head Office</h4>
                <span>123 Main Street, Colombo</span>
            </div>
        </div>

        <div class="info-box">
            <div class="icon">✉️</div>
            <div>
                <h4>Email Us</h4>
                <span>support@royalbank.lk</span>
            </div>
        </div>

        <div class="info-box">
            <div class="icon">📞</div>
            <div>
                <h4>Call Us</h4>
                <span>+94 11 234 5678</span>
            </div>
        </div>

        <div class="social">
            <a href="#">f</a>
            <a href="#">in</a>
            <a href="#">t</a>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="form-area">
        <h2>Send us a message</h2>

        <form>
            <div class="form-row">
                <input type="text" placeholder="Name">
                <input type="email" placeholder="Email">
            </div>

            <div class="form-row">
                <input type="text" placeholder="Phone">
                <input type="text" placeholder="Subject">
            </div>

            <textarea placeholder="Message"></textarea>

            <button type="submit">Send</button>
        </form>
    </div>
</div>

<!-- MAP -->
<div class="map">
<iframe 
src="https://maps.google.com/maps?q=colombo&t=&z=13&ie=UTF8&iwloc=&output=embed">
</iframe>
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
