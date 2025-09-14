<?php
// includes/header.php
require_once __DIR__ . '/session.php';
$config = require __DIR__ . '/../config/config.php';
$user = $_SESSION['user'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Covid Booking System</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="/covid_booking_system/assets/css/style.css" rel="stylesheet">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
  <div class="d-flex flex-column min-vh-100">
    <header>
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
        <div class="container">
          <!-- Brand -->
          <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo $config['app_url']; ?>/">
            <i class="bi bi-shield-plus me-2"></i> COVID Booking
          </a>

          <!-- Toggle button (mobile) -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
          </button>

          <!-- Navbar items -->
          <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center">
              <?php if ($user): ?>
                <!-- User info -->
                <li class="nav-item me-3">
                  <span class="nav-link text-white fw-semibold">
                    <i class="bi bi-person-circle me-1"></i>
                    <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>
                    <span class="badge bg-light text-dark ms-2">
                      <?php echo ucfirst(htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8')); ?>
                    </span>
                  </span>
                </li>
                <!-- Logout -->
                <li class="nav-item">
                  <a class="btn btn-sm btn-outline-light" href="<?php echo $config['app_url']; ?>/auth/logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                  </a>
                </li>
              <?php else: ?>
                <!-- Login -->
                <li class="nav-item">
                  <a class="btn btn-sm btn-light" href="<?php echo $config['app_url']; ?>/auth/login.php">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <!-- Main Content Start -->
    <main class="flex-grow-1 container py-4">
