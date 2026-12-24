<?php
require_once __DIR__ . "/auth_logic_otp.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nari Raksha-women_safety</title>

<meta name="description"
content="Women Safety System using PHP MySQL with Live Location and SOS Alert">

<meta name="keywords"
content="Women Safety, SOS Alert, Live Location, Emergency Contact, Police">

<link rel="icon" href="images/loadingimg.png">

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Font Awesome -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<!-- AOS -->

<link href="https://unpkg.com/aos@2.3.4/dist/aos.css"
rel="stylesheet">

<!-- Custom CSS -->

<link rel="stylesheet"
href="css/style.css">


<style>
body.auth-locked > *:not(#loader):not(#authOverlay){filter:blur(4px);}
.auth-overlay{position:fixed;inset:0;z-index:99998;display:flex;align-items:center;justify-content:center;padding:20px;overflow:auto;}
.auth-backdrop{position:absolute;inset:0;background:rgba(18,8,17,.72);backdrop-filter:blur(8px);}
.auth-card{position:relative;width:min(430px,100%);background:#fff;border-radius:24px;padding:30px;box-shadow:0 25px 80px rgba(0,0,0,.35);z-index:1;animation:authIn .35s ease;}
@keyframes authIn{from{opacity:0;transform:translateY(16px) scale(.98)}to{opacity:1;transform:none}}
.auth-logo{width:68px;height:68px;border-radius:20px;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;background:#FCC1D9;color:#410D31;font-size:30px;}
.auth-card h2{text-align:center;color:#280924;font-weight:800;margin:0}.auth-subtitle{text-align:center;color:#777;margin:7px 0 22px;font-size:14px}
.auth-card label{display:block;font-weight:700;color:#410D31;font-size:14px;margin:14px 0 7px}.auth-input-wrap{display:flex;align-items:center;border:1px solid #ddd;border-radius:13px;min-height:52px;padding:0 13px;background:#fff;transition:.2s}.auth-input-wrap:focus-within{border-color:#942A5F;box-shadow:0 0 0 3px rgba(148,42,95,.12)}.auth-input-wrap>i{color:#942A5F;width:22px}.auth-input-wrap input{border:0;outline:0;width:100%;padding:0 8px;font-size:15px;background:transparent}.eye-btn{border:0;background:transparent;color:#777;cursor:pointer;padding:4px}.auth-btn{width:100%;border:0;border-radius:13px;background:#410D31;color:#fff;padding:14px;margin-top:20px;font-weight:700;transition:.2s}.auth-btn:hover{background:#601641;transform:translateY(-1px)}.forgot-btn{display:block;width:100%;border:0;background:none;color:#942A5F;font-weight:700;margin-top:15px;padding:5px}.auth-alert{padding:11px 13px;border-radius:12px;font-size:13px;margin-bottom:14px}.auth-alert.error{background:#fff0f1;color:#a11}.auth-alert.success{background:#eefaf2;color:#176b35}.auth-note{margin-top:18px;text-align:center;color:#888;font-size:11px}.auth-note i{color:#942A5F;margin-right:4px}.auth-back-form{margin:0}.verified-phone{background:#eefaf2;color:#176b35;border-radius:12px;padding:10px 12px;font-size:13px;text-align:center;margin-bottom:14px}.verified-phone i{margin-right:5px}.auth-back-form{margin:0}.verified-phone{background:#eefaf2;color:#176b35;border-radius:12px;padding:10px 12px;font-size:13px;text-align:center;margin-bottom:14px}.verified-phone i{margin-right:5px}
body.auth-locked{overflow:hidden}.auth-locked #loader{z-index:99999}
@media(max-width:576px){.auth-card{padding:24px 19px;border-radius:20px}.auth-logo{width:60px;height:60px;font-size:27px}}
</style>

</head>

<body>

<div id="loader">

    <div class="loader-content">

        <img
            src="images/loadingimg.png"
            alt="Nari Raksha"
            class="loader-logo"
        >

        <div class="loader-line">
            <span></span>
        </div>

        <div class="loader-text">
            Your safety is our priority...
            <span class="dots">...</span>
        </div>

    </div>

</div>

<?php if (!isset($_SESSION['user_id'])): ?>
<div id="authOverlay" class="auth-overlay">
    <div class="auth-backdrop"></div>
    <div class="auth-card" role="dialog" aria-modal="true" aria-label="Nari Raksha Authentication">
        <div class="auth-logo"><i class="fa-solid fa-shield-heart"></i></div>
        <h2>Nari Raksha</h2>
        <p class="auth-subtitle">Enter your mobile number to continue securely</p>
        <?php if (!empty($auth_message)): ?><div class="auth-alert <?php echo $auth_message_type === 'success' ? 'success' : 'error'; ?>"><?php echo htmlspecialchars($auth_message); ?></div><?php endif; ?>

        <?php if ($auth_step === 'phone'): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="auth_action" value="phone_continue">
            <label for="authPhone">Mobile Number</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-mobile-screen-button"></i><input id="authPhone" type="tel" name="phone" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" placeholder="Enter your mobile number" required></div>
            <button class="auth-btn" type="submit"><i class="fa-solid fa-arrow-right"></i> Continue</button>
        </form>
        <div class="auth-note"><i class="fa-solid fa-circle-info"></i> New users verify their mobile with OTP and then create a password.</div>

        <?php elseif ($auth_step === 'existing_password'): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="auth_action" value="existing_login">
            <label>Mobile Number</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-mobile-screen-button"></i><input type="tel" value="<?php echo htmlspecialchars($_SESSION['auth_phone'] ?? ''); ?>" readonly></div>
            <label for="authPassword">Password</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-lock"></i><input id="authPassword" type="password" name="password" placeholder="Enter your password" required><button type="button" class="eye-btn" onclick="togglePasswordField('authPassword','authEye')"><i id="authEye" class="fa-solid fa-eye"></i></button></div>
            <button class="auth-btn" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login Securely</button>
        </form>
        <button class="forgot-btn" type="button" onclick="showForgotPassword()">Forgot Password?</button>
        <form method="POST" class="auth-back-form"><input type="hidden" name="auth_action" value="back_to_phone"><button class="forgot-btn" type="submit">← Change Mobile Number</button></form>

        <?php elseif ($auth_step === 'verify_new_otp'): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="auth_action" value="verify_new_otp">
            <label for="newOtp">OTP Verification</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-key"></i><input id="newOtp" type="text" name="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" placeholder="Enter 6 digit OTP" required></div>
            <button class="auth-btn" type="submit"><i class="fa-solid fa-circle-check"></i> Verify OTP</button>
        </form>
        <form method="POST" class="auth-back-form"><input type="hidden" name="auth_action" value="back_to_phone"><button class="forgot-btn" type="submit">← Start Again</button></form>

        <?php elseif ($auth_step === 'create_password'): ?>
        <div class="verified-phone"><i class="fa-solid fa-circle-check"></i> Mobile verified: <?php echo htmlspecialchars($_SESSION['auth_phone'] ?? ''); ?></div>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="auth_action" value="create_password">
            <label for="newPassword">Create Password</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-lock"></i><input id="newPassword" type="password" name="new_password" placeholder="Minimum 6 characters" required><button type="button" class="eye-btn" onclick="togglePasswordField('newPassword','newEye')"><i id="newEye" class="fa-solid fa-eye"></i></button></div>
            <label for="confirmPassword">Confirm Password</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-lock"></i><input id="confirmPassword" type="password" name="confirm_password" placeholder="Confirm password" required><button type="button" class="eye-btn" onclick="togglePasswordField('confirmPassword','confirmEye')"><i id="confirmEye" class="fa-solid fa-eye"></i></button></div>
            <button class="auth-btn" type="submit"><i class="fa-solid fa-user-check"></i> Create Account</button>
        </form>

        <?php elseif ($auth_step === 'forgot_phone'): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="auth_action" value="forgot_phone">
            <label for="forgotPhone">Registered Mobile Number</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-mobile-screen-button"></i><input id="forgotPhone" type="tel" name="phone" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" placeholder="Enter registered number" required></div>
            <button class="auth-btn" type="submit"><i class="fa-solid fa-paper-plane"></i> Send OTP</button>
        </form>
        <button class="forgot-btn" type="button" onclick="showLoginStep()">← Back</button>

        <?php elseif ($auth_step === 'verify_reset_otp'): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="auth_action" value="verify_reset_otp">
            <label for="resetOtp">6 Digit OTP</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-key"></i><input id="resetOtp" type="text" name="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" placeholder="Enter OTP" required></div>
            <button class="auth-btn" type="submit"><i class="fa-solid fa-circle-check"></i> Verify OTP</button>
        </form>
        <button class="forgot-btn" type="button" onclick="showForgotPassword()">← Request New OTP</button>

        <?php elseif ($auth_step === 'reset_password'): ?>
        <form method="POST" autocomplete="off">
            <input type="hidden" name="auth_action" value="reset_password">
            <label for="resetNewPassword">New Password</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-lock"></i><input id="resetNewPassword" type="password" name="new_password" placeholder="Minimum 6 characters" required></div>
            <label for="resetConfirmPassword">Confirm Password</label>
            <div class="auth-input-wrap"><i class="fa-solid fa-lock"></i><input id="resetConfirmPassword" type="password" name="confirm_password" placeholder="Confirm new password" required></div>
            <button class="auth-btn" type="submit"><i class="fa-solid fa-key"></i> Change Password</button>
        </form>
        <?php endif; ?>
        <div class="auth-note"><i class="fa-solid fa-shield-halved"></i> Your mobile number is your login ID.</div>
    </div>
</div>
<?php endif; ?>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg fixed-top">

<div class="container">

<a class="navbar-brand d-flex align-items-center" href="index.php">
    <img src="images/logo.png" alt="Nari Raksha" class="navbar-logo">
</a>

<button
class="navbar-toggler"

type="button"

data-bs-toggle="collapse"

data-bs-target="#menu">

<span>

<i class="fa-solid fa-bars"></i>

</span>

</button>

<div
class="collapse navbar-collapse"

id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link active"

href="index.php">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link"

href="#about">

About

</a>

</li>

<li class="nav-item">

<a class="nav-link"

href="#features">

Features

</a>

</li>

<li class="nav-item">

<a class="nav-link"

href="#services">

Services

</a>

</li>

<li class="nav-item">

<a class="nav-link"

href="#contact">

Contact

</a>

</li>
<?php if (isset($_SESSION['user_id'])): ?>

<li class="nav-item">

<a class="nav-link logout-btn"

href="?logout=1">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</li>

<?php endif; ?>

</ul>

</div>

</div>

</nav>
<!-- ===========================
        HERO SECTION START
============================ -->

<section class="hero"> 
 
<div class="container"> 
 
<div class="row align-items-center"> 
 
<div class="col-lg-6 col-md-12 hero-left" data-aos="fade-right"> 
 
<h5 class="welcome-text"> 
 
<i class="fa-solid fa-shield-heart"></i> 
 
Welcome To Women Safety System 
 
</h5> 
 
<h1> 
 
Your Safety <br> 
 
<span>Our Priority</span> 
 
</h1> 
 
<p> 
 
Women Safety System is a smart emergency platform that helps women stay safe by sending instant SOS alerts, sharing live location, notifying emergency contacts, and connecting with police during emergencies. 
 
</p> 
 
<div class="hero-info"> 
 
<div> 
 
<h3>24x7</h3> 
 
<p>Emergency Support</p> 
 
</div> 
 
<div> 
 
<h3>100%</h3> 
 
<p>Secure System</p> 
 
</div> 
 
<div> 
 
<h3>Live</h3> 
 
<p>GPS Tracking</p> 
 
</div> 
 
</div> 
 
</div> 
 
<div class="col-lg-6 col-md-12 hero-right text-center" data-aos="fade-left"> 

    <a href="emergency_sos.php" class="sos-dashboard-btn">

        <div class="sos-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div class="sos-title">
            SOS
        </div>

        <div class="sos-subtitle">
            Emergency Dashboard
        </div>

        <div class="sos-click">
            Click to Open
        </div>

    </a>

</div> 
 
</div> 
 
</div> 
 
</section>
<!-- ===========================
       HERO END
============================ -->

<!-- ===========================
       ABOUT SECTION START
============================ -->

<section class="about-section" id="about">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6" data-aos="fade-right">

<img
src="images/homebanner.png"
class="img-fluid"
alt="About">

</div>

<div class="col-lg-6" data-aos="fade-left">

<h5>

ABOUT OUR SYSTEM

</h5>

<h2>

Smart Women Safety & Emergency Assistance

</h2>

<p>

The Women Safety System is designed to provide immediate assistance during emergency situations. With just one click, users can send SOS alerts, share their live location, notify trusted contacts, and inform nearby police authorities.

</p>

<p>

This platform focuses on personal safety using modern technology such as GPS tracking, emergency notifications, and secure user management.

</p>

<div class="row mt-4">

<div class="col-6">

<div class="about-box">

<i class="fa-solid fa-location-dot"></i>

<h4>Live GPS</h4>

<p>

Real-time Location Sharing

</p>

</div>

</div>

<div class="col-6">

<div class="about-box">

<i class="fa-solid fa-bell"></i>

<h4>Instant SOS</h4>

<p>

One Click Emergency Alert

</p>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- ===========================
       ABOUT SECTION END
============================ -->
<!-- ===========================
        FEATURES SECTION START
=========================== -->

<section class="features-section py-5" id="features">

<div class="container">

<div class="text-center mb-5">

<h5 class="section-subtitle">
OUR FEATURES
</h5>

<h2 class="section-title">
Women Safety System Features
</h2>

<p class="section-text">
Fast, Secure and Smart Emergency Assistance
</p>

</div>

<div class="row g-4">

<!-- Register -->

<div class="col-lg-4 col-md-6">

<div class="feature-card" data-aos="zoom-in">

<div class="feature-icon">

<i class="fa-solid fa-user-plus"></i>

</div>

<h4>Register Account</h4>

<p>
Create your account securely and access all safety features.
</p>

</div>

</div>

<!-- Login -->

<div class="col-lg-4 col-md-6">

<div class="feature-card" data-aos="zoom-in">

<div class="feature-icon">

<i class="fa-solid fa-right-to-bracket"></i>

</div>

<h4>Secure Login</h4>

<p>
Login safely using your registered credentials.
</p>

</div>

</div>

<!-- Location -->

<div class="col-lg-4 col-md-6">

<div class="feature-card" data-aos="zoom-in">

<div class="feature-icon">

<i class="fa-solid fa-location-dot"></i>

</div>

<h4>Track Live Location</h4>

<p>
Share your real-time GPS location instantly.
</p>

</div>

</div>

<!-- SOS -->

<div class="col-lg-4 col-md-6">

<div class="feature-card" data-aos="zoom-in">

<div class="feature-icon">

<i class="fa-solid fa-triangle-exclamation"></i>

</div>

<h4>Send SOS Alert</h4>

<p>
Emergency SOS with one single click.
</p>

</div>

</div>

<!-- Contacts -->

<div class="col-lg-4 col-md-6">

<div class="feature-card" data-aos="zoom-in">

<div class="feature-icon">

<i class="fa-solid fa-users"></i>

</div>

<h4>Emergency Contacts</h4>

<p>
Notify your trusted family and friends instantly.
</p>

</div>

</div>

<!-- History -->

<div class="col-lg-4 col-md-6">

<div class="feature-card" data-aos="zoom-in">

<div class="feature-icon">

<i class="fa-solid fa-clock-rotate-left"></i>

</div>

<h4>Alert History</h4>

<p>
View all previously sent emergency alerts.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- ===========================
        HOW IT WORKS
=========================== -->

<section class="process-section py-5" id="services">

<div class="container">

<div class="text-center mb-5">

<h5>HOW IT WORKS</h5>

<h2>Emergency Process</h2>

</div>

<div class="row text-center">

<div class="col-lg-3 col-md-6">

<div class="process-box" data-aos="fade-up">

<div class="process-number">1</div>

<i class="fa-solid fa-user"></i>

<h4>Login</h4>

<p>User logs into the Women Safety System.</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="process-box" data-aos="fade-up">

<div class="process-number">2</div>

<i class="fa-solid fa-location-dot"></i>

<h4>Track Location</h4>

<p>Current GPS location is captured automatically.</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="process-box" data-aos="fade-up">

<div class="process-number">3</div>

<i class="fa-solid fa-bell"></i>

<h4>Send SOS</h4>

<p>Emergency alert is sent to police and contacts.</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="process-box" data-aos="fade-up">

<div class="process-number">4</div>

<i class="fa-solid fa-shield-heart"></i>

<h4>Get Help</h4>

<p>Police and family receive your live location.</p>

</div>

</div>

</div>

</div>

</section>


<!-- ===========================
        TESTIMONIAL SECTION
=========================== -->

<section class="testimonial-section py-5">

<div class="container">

<div class="text-center mb-5">

<h5 class="section-subtitle">

Testimonials

</h5>

<h2 class="section-title">

What People Say

</h2>

</div>

<div class="row">

<div class="col-lg-4">

<div class="testimonial-card">

<img src="images/user.png">

<h4>Anjali Sharma</h4>

<h6>Student</h6>

<p>

This application gives me confidence while travelling alone.
Very easy to use.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="testimonial-card">

<img src="images/user2.png">

<h4>Priya Singh</h4>

<h6>Software Engineer</h6>

<p>

The SOS feature works instantly.
Amazing project for women safety.

</p>

</div>

</div>

<div class="col-lg-4">

<div class="testimonial-card">

<img src="images/user3.png">

<h4>Neha Verma</h4>

<h6>Teacher</h6>

<p>

Live Location Sharing makes this system really helpful.

</p>

</div>

</div>

</div>

</div>

</section>


<!-- ===========================
        CONTACT SECTION
=========================== -->

<section class="contact-section py-5" id="contact">

<div class="container">

<div class="text-center mb-5">

<h5>

Contact Us

</h5>

<h2>

Need Help?

</h2>

</div>

<div class="row">

<div class="col-lg-6">

<form>

<div class="mb-3">

<input
type="text"
class="form-control"
placeholder="Full Name">

</div>

<div class="mb-3">

<input
type="email"
class="form-control"
placeholder="Email Address">

</div>

<div class="mb-3">

<input
type="text"
class="form-control"
placeholder="Subject">

</div>

<div class="mb-3">

<textarea
rows="6"
class="form-control"
placeholder="Message"></textarea>

</div>

<button class="btn btn-main w-100">

Send Message

</button>

</form>

</div>

<div class="col-lg-6">

<div class="contact-info">

<h3>

Emergency Contact

</h3>

<p>

<i class="fa-solid fa-phone"></i>

Police : 112

</p>

<p>

<i class="fa-solid fa-truck-medical"></i>

Ambulance : 108

</p>

<p>

<i class="fa-solid fa-envelope"></i>

support@womensafety.com

</p>

<p>

<i class="fa-solid fa-location-dot"></i>

Bulandshahr, Uttar Pradesh

</p>

</div>

</div>

</div>

</div>

</section>


<!-- ===========================
        FOOTER
=========================== -->

<footer>

<div class="container">

<div class="row">

<div class="col-lg-4">

<h3>

Women Safety

</h3>

<p>

Your safety is our highest priority.
Stay Safe Stay Strong.

</p>

</div>

<div class="col-lg-4">

<h3>

Quick Links

</h3>

<ul>

<li><a href="index.php">Home</a></li>





</ul>

</div>

<div class="col-lg-4">

<h3>

Follow Us

</h3>

<a href="#"><i class="fab fa-facebook"></i></a>

<a href="#"><i class="fab fa-instagram"></i></a>

<a href="#"><i class="fab fa-twitter"></i></a>

<a href="#"><i class="fab fa-youtube"></i></a>

</div>

</div>

<hr>

<p class="text-center">

© 2026 Women Safety System | Developed in PHP & MySQL

</p>

</div>

</footer>


<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS -->

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>

AOS.init({

duration:1000,

once:true

});

</script>

<!-- Custom JS -->

<script src="js/script.js"></script>


<script>
function toggleAuthPassword(){const p=document.getElementById('authPassword'),e=document.getElementById('authEye');if(!p)return;p.type=p.type==='password'?'text':'password';e.className=p.type==='password'?'fa-solid fa-eye':'fa-solid fa-eye-slash';}
function showAuthStep(step){
    const form=document.createElement('form'); form.method='POST'; form.style.display='none';
    const a=document.createElement('input');a.name='auth_action';a.value='noop';form.appendChild(a);document.body.appendChild(form);
    // Client-side step switching only works for login/forgot before a server response by reloading with a harmless hash.
    if(step==='forgot_phone'){location.hash='forgot'; document.querySelector('.auth-card').querySelector('form')?.remove(); document.querySelector('.auth-card').innerHTML=`<div class="auth-logo"><i class="fa-solid fa-key"></i></div><h2>Reset Password</h2><p class="auth-subtitle">Enter your registered phone number</p><form method="POST"><input type="hidden" name="auth_action" value="send_otp"><label>Registered Phone Number</label><div class="auth-input-wrap"><i class="fa-solid fa-mobile-screen-button"></i><input type="tel" name="phone" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" placeholder="Enter registered number" required></div><button class="auth-btn" type="submit"><i class="fa-solid fa-paper-plane"></i> Send OTP</button></form><button class="forgot-btn" type="button" onclick="location.href='index.php'">← Back to Login</button><div class="auth-note"><i class="fa-solid fa-shield-halved"></i> Secure password recovery</div>`;}
    else if(step==='login'){location.href='index.php';}
}
<?php if (!isset($_SESSION['user_id'])): ?>
window.addEventListener('load',()=>{
    document.body.classList.add('auth-locked');
});
<?php endif; ?>
</script>



<script>
function togglePasswordField(id, eyeId){const input=document.getElementById(id),eye=document.getElementById(eyeId);if(!input)return;input.type=input.type==='password'?'text':'password';if(eye)eye.className=input.type==='password'?'fa-solid fa-eye':'fa-solid fa-eye-slash';}
function showForgotPassword(){window.location.href='index.php?auth=forgot';}
function showLoginStep(){window.location.href='index.php';}
</script>
</body>

</html>