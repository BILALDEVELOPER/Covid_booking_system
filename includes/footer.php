<?php // includes/footer.php ?>

    </main>
    <!-- Footer Start -->
    <footer class="pt-5 text-light mt-auto">
      <div class="container">
        <div class="row gy-4 justify-content-center">

          <!-- About Section -->
          <div class="col-md-4 d-flex justify-content-center">
            <div class="text-md-start p-md-0 p-3">
              <h4 class="fw-bold text-white text-uppercase" style="font-family: 'Poppins', sans-serif;">
                Covid Booking
              </h4>
              <p class="small mt-2" style="font-family: 'Roboto', sans-serif;">
                A secure online system for booking Covid-19 tests & vaccinations. Easy, reliable, and fast for everyone.
              </p>
              <div class="d-flex justify-content-md-start justify-content-center mt-3">
                <a href="#" class="me-2 social-link"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="me-2 social-link"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="me-2 social-link"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fa-brands fa-linkedin-in"></i></a>
              </div>
            </div>
          </div>

          <!-- Quick Links -->
          <div class="col-md-4 d-flex justify-content-center">
            <div>
              <h6 class="fw-bold mb-3 text-white text-start" style="font-family: 'Poppins', sans-serif;">
                Quick Links
              </h6>
              <ul class="list-unstyled footer-links text-start">
                <li><a href="/covid_booking_system/index.php"><i class="fa-solid fa-house me-2"></i>Home</a></li>
                <li><a href="/covid_booking_system/auth/login.php"><i class="fa-solid fa-right-to-bracket me-2"></i>Login</a></li>
                <li><a href="/covid_booking_system/auth/register_patient.php"><i class="fa-solid fa-user-plus me-2"></i>Register Patient</a></li>
                <li><a href="/covid_booking_system/auth/register_hospital.php"><i class="fa-solid fa-hospital me-2"></i>Register Hospital</a></li>
              </ul>
            </div>
          </div>

          <!-- Contact Info -->
          <div class="col-md-4 d-flex justify-content-center">
            <div class="text-start">
              <h6 class="fw-bold mb-3 text-white" style="font-family: 'Poppins', sans-serif;">Contact</h6>
              <p class="small mb-1"><i class="fa-solid fa-envelope me-2"></i> support@covidbooking.com</p>
              <p class="small mb-1"><i class="fa-solid fa-phone me-2"></i> +92 300 1234567</p>
              <p class="small"><i class="fa-solid fa-location-dot me-2"></i> Lahore, Pakistan</p>
            </div>
          </div>
        </div>

        <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">

        <div class="text-center small" style="font-family: 'Roboto', sans-serif;">
          <p class="mb-0">&copy; <?php echo date("Y"); ?> Covid Booking System. All rights reserved.</p>
        </div>
      </div>
    </footer>
    <!-- Footer End -->
  </div>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

  <!-- FontAwesome (CDN, fixed) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<style>
  .footer-links li {
    margin-bottom: 8px;
  }
  .footer-links a {
    color: #f6ab13;
    font-family: 'Roboto', sans-serif;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    text-decoration: none;
  }
  .footer-links a:hover {
    color: #f05d23;
    padding-left: 5px;
  }

  .social-link {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 36px;
    height: 36px;
    background: #0077b6;
    color: #fff;
    border-radius: 50%;
    transition: all 0.3s ease;
    font-size: 16px;
    text-decoration: none;
  }
  .social-link:hover {
    background: #f6ab13;
    color: #fff;
    transform: translateY(-3px);
  }
</style>
