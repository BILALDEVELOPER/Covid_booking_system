<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/utils.php';
require_once __DIR__ . '/includes/header.php';

// Landing: route user to their dashboard by role.
if (is_logged_in()) {
    $role = current_user()['role'];
    if ($role === 'admin') {
        redirect('/covid_booking_system/admin/dashboard.php');
    } elseif ($role === 'hospital') {
        redirect('/covid_booking_system/hospital/dashboard.php');
    } else {
        redirect('/covid_booking_system/patient/dashboard.php');
    }
}
?>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">
<style>
/* ========== Global Reset ========== */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background-color: #ffffff;
  font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #011638;
  line-height: 1.6;
}

/* ========== Navbar ========== */
.navbar {
  background-color: #003366 !important;
}

.navbar .nav-link {
  color: #fff !important;
  font-weight: 500;
}

.navbar .nav-link:hover {
  color: #00b4d8 !important;
}

/* ========== Hero Section ========== */
.landing-hero {
  min-height: 50vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: url('assets/images/covid-bg.jpg') no-repeat center center/cover;
  position: relative;
}

.landing-hero::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(255, 255, 255, 0.6);
}

.landing-box {
  position: relative;
  background: #fff;
  border-radius: 20px;
  padding: 3rem 2rem;
  max-width: 750px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  animation: fadeInUp 1s ease;
}

.landing-box h1 {
  font-weight: 700;
  color: #003366;
  margin-bottom: 1rem;
}

.landing-box p {
  color: #011638;
  font-size: 1.1rem;
  margin-bottom: 2rem;
}

/* ========== Buttons ========== */
.btn-primary {
  background: #00b4d8;
  border: none;
  font-weight: 600;
  color: #fff;
}

.btn-primary:hover {
  background: #0090b0;
}

.btn-secondary {
  background: #90e0ef;
  border: none;
  color: #003366;
  font-weight: 600;
}

.btn-secondary:hover {
  background: #00b4d8;
  color: #fff;
}

/* ========== Features Section ========== */
.features {
  padding: 80px 20px;
}

.features h2 {
  text-align: center;
  font-weight: 700;
  color: #003366;
  margin-bottom: 3rem;
}

.feature-box {
  background: #fff;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  text-align: center;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.feature-box:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.feature-box i {
  font-size: 50px;
  color: #00b4d8;
  margin-bottom: 15px;
}

.feature-box h5 {
  font-weight: 600;
  margin-bottom: 10px;
  color: #011638;
}

/* ========== How it Works ========== */
.how-it-works {
  padding: 80px 20px;
  background: #f8f9fa;
}

.how-it-works h2 {
  text-align: center;
  font-weight: 700;
  color: #003366;
  margin-bottom: 3rem;
}

.step {
  text-align: center;
  padding: 20px;
}

.step i {
  font-size: 40px;
  color: #00b4d8;
  margin-bottom: 15px;
}

.step h6 {
  font-weight: 600;
  color: #011638;
}

/* ========== CTA ========== */
.cta {
  padding: 80px 20px;
  text-align: center;
}

.cta h2 {
  font-weight: 700;
  color: #003366;
  margin-bottom: 1rem;
}

.cta p {
  color: #2b2d42;
  margin-bottom: 2rem;
  font-size: 1.1rem;
}

/* ========== Forms ========== */
.form-control {
  border-radius: 8px;
  border: 1px solid #ccc;
  padding: 10px;
}

.form-control:focus {
  border-color: #00b4d8;
  box-shadow: 0 0 5px rgba(0,180,216,0.4);
}

/* ========== Cards / Boxes ========== */
.card {
  border: none;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.card h5 {
  color: #003366;
}

/* ========== Headings ========== */
h1, h2, h3, h4, h5, h6 {
  font-weight: 700;
  color: #003366;
}

/* ========== Footer ========== */
footer {
  background-color: #003366;
  color: #fff;
  padding: 20px 0;
  text-align: center;
}

footer a {
  color: #00b4d8;
  text-decoration: none;
}

footer a:hover {
  color: #90e0ef;
}

</style>

<!-- Hero -->
<div class="landing-hero">
  <div class="landing-box mt-md-0 mt-5 mx-3">
    <h1>Online COVID Test & Vaccination Booking System</h1>
    <p>Book your COVID-19 test or vaccination appointment easily and securely.  
    Please <a href="auth/login.php" class="fw-bold text-decoration-none">login</a> or register below.</p>
    <div class="landing-btns d-flex justify-content-center gap-3 flex-wrap">
      <a class="btn btn-primary" href="auth/register_patient.php">Register as Patient</a>
      <a class="btn btn-secondary" href="auth/register_hospital.php">Register Hospital</a>
    </div>
  </div>
</div>

<!-- Features -->
<section class="features container">
  <h2>Our Services</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="feature-box">
        <i class="bi bi-heart-pulse"></i>
        <h5>COVID-19 Tests</h5>
        <p>Get fast and accurate testing at certified hospitals near you.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <i class="bi bi-shield-check"></i>
        <h5>Vaccinations</h5>
        <p>Register for your COVID-19 vaccination with trusted hospitals.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="feature-box">
        <i class="bi bi-calendar-check"></i>
        <h5>Easy Booking</h5>
        <p>Book appointments online anytime with instant confirmation.</p>
      </div>
    </div>
  </div>
</section>

<!-- How it Works -->
<section class="how-it-works container-fluid">
  <h2>How It Works</h2>
  <div class="row g-4 justify-content-center">
    <div class="col-md-3 step">
      <i class="bi bi-person-plus"></i>
      <h6>1. Register</h6>
      <p>Create your account as Patient or Hospital.</p>
    </div>
    <div class="col-md-3 step">
      <i class="bi bi-building"></i>
      <h6>2. Choose Hospital</h6>
      <p>Select from our trusted network of hospitals.</p>
    </div>
    <div class="col-md-3 step">
      <i class="bi bi-clipboard-check"></i>
      <h6>3. Book Appointment</h6>
      <p>Pick a date and time slot for your test or vaccination.</p>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="cta">
  <h2>Protect Yourself & Others</h2>
  <p>Join our platform to access safe, fast, and secure COVID-19 services today.</p>
  <a class="btn btn-primary me-2" href="auth/login.php">Login</a>
  <a class="btn btn-secondary" href="auth/register_patient.php">Register Now</a>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
