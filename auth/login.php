<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_once __DIR__ . '/../includes/header.php';

$email = $_POST['email'] ?? '';
$pass  = $_POST['password'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $mysqli->prepare("SELECT u.*, h.status AS hospital_status 
        FROM users u 
        LEFT JOIN hospitals h ON (u.id=h.user_id) 
        WHERE u.email=? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && password_verify($pass, $user['password_hash'])) {
        if ($user['role'] === 'hospital' && $user['hospital_status'] !== 'approved') {
            $error = '⚠️ Hospital account pending admin approval.';
        } else {
            unset($user['password_hash']);
            login_user($user);
            redirect('/covid_booking_system/');
        }
    } else {
        $error = '❌ Invalid email or password.';
    }
}
?>

<style>
/* ===== Auth Forms (Login, Hospital Reg, Patient Reg) ===== */
.auth-card {
  border-radius: 15px;
  background: linear-gradient(135deg, #003366, #4a90e2);
  color: #fff;
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  transition: transform 0.3s, box-shadow 0.3s;
}

.auth-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

.auth-card h2 {
  font-weight: 700;
  color: #fff !important;
}

.auth-card .form-label {
  font-weight: 600;
  color: #c7c7c7ff;
}

.auth-card .form-control {
  border-radius: 8px;
  border: 1px solid #ddd;
  transition: border-color 0.2s, box-shadow 0.2s;
}

.auth-card .form-control:focus {
  border-color: #4a90e2;
  box-shadow: 0 0 6px rgba(74,144,226,0.6);
}

.auth-card .btn-primary,
.auth-card .btn-success,
.auth-card .btn-info {
  background: #497dffff;
  border: none;
  font-weight: 600;
  border-radius: 8px;
  transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
}

.auth-card .btn-primary:hover,
.auth-card .btn-success:hover,
.auth-card .btn-info:hover {
  background: #4a90e2;
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}

.auth-card .btn-outline-secondary {
  border-radius: 8px;
  font-weight: 600;
  border: 1px solid #003366;
  color: #003366;
  transition: all 0.3s;
}

.auth-card .btn-outline-secondary:hover {
  background: #003366;
  color: #fff;
}

.auth-card .btn-link {
  color: #ffffffff;
  text-decoration: none;
  font-weight: 600;
}

.auth-card .btn-link:hover {
  text-decoration: underline;
}

/* Alerts */
.auth-card .alert {
  border-radius: 8px;
  font-weight: 500;
}

</style>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card auth-card my-5">
        <div class="card-body my-3 p-4">
          <h2 class="text-center mb-4">🔑 Login</h2>
          <?php if($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
          <?php endif; ?>
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" required value="<?php echo e($email); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Login</button>
          </form>
          <hr>
          <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary w-50" href="register_patient.php">👤 Patient Sign Up</a>
            <a class="btn btn-outline-secondary w-50" href="register_hospital.php">🏥 Hospital Sign Up</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
