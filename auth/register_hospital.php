<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/utils.php';
require_once __DIR__ . '/../includes/header.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$pass = $_POST['password'] ?? '';
$hname = $_POST['hospital_name'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mysqli->begin_transaction();
    try {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $role = 'hospital';
        $stmt = $mysqli->prepare("INSERT INTO users (role, name, email, phone, address, city, password_hash) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssss', $role, $name, $email, $phone, $address, $city, $hash);
        $stmt->execute();
        $user_id = $stmt->insert_id;

        $status = 'pending';
        $avail = 0;
        $stmt2 = $mysqli->prepare("INSERT INTO hospitals (user_id, name, address, city, status, available_vaccines, is_active) VALUES (?,?,?,?,?,?,1)");
        $stmt2->bind_param('issssi', $user_id, $hname, $address, $city, $status, $avail);
        $stmt2->execute();

        $mysqli->commit();
        $msg = '✅ Registration submitted! Wait for Admin approval.';
    } catch (Exception $e) {
        $mysqli->rollback();
        $msg = '❌ Error: ' . $e->getMessage();
    }
}
?>
<style>
/* ===== Auth Forms (Login, Hospital Reg, Patient Reg) ===== */
.auth-card {
  border-radius: 12px;
  background: linear-gradient(135deg, #003366, #4a90e2);
  color: #fff;
  box-shadow: 0 8px 25px rgba(0,0,0,0.25);
  transition: transform 0.3s, box-shadow 0.3s;
  padding: 20px 25px;  /* 👈 form ke andar spacing */
  max-width: 750px;    /* 👈 form ki width control */
  margin: auto;
}

.auth-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 30px rgba(0,0,0,0.35);
}

.auth-card h2 {
  font-weight: 700;
  font-size: 1.6rem;
  margin-bottom: 20px;
  color: #fff !important;
}

.auth-card .form-label {
  font-weight: 500;
  font-size: 0.9rem;
  color: #e6e6e6;
  margin-bottom: 3px;
}

.auth-card .form-control {
  border-radius: 6px;
  border: 1px solid #ccc;
  padding: 6px 10px;
  font-size: 0.9rem;
}

.auth-card .form-control:focus {
  border-color: #4a90e2;
  box-shadow: 0 0 5px rgba(74,144,226,0.5);
}

/* Buttons */
.auth-card .btn-success {
  background: #3d7cff;
  border: none;
  font-size: 0.9rem;
  padding: 6px 16px;
  border-radius: 6px;
  font-weight: 600;
}

.auth-card .btn-success:hover {
  background: #2f66d3;
  box-shadow: 0 5px 15px rgba(0,0,0,0.25);
}

.auth-card .btn-link {
  font-size: 0.9rem;
  color: #fff;
  text-decoration: none;
  font-weight: 500;
}

.auth-card .btn-link:hover {
  text-decoration: underline;
}


</style>


<div class="form-wrapper no-header-footer-gap">
  <div class="card auth-card my-5">
    <div class="card-body p-4 my-3">
      <h2 class="text-center mb-4">🏥 Hospital Registration</h2>
      <?php if($msg): ?>
        <div class="alert alert-info"><?php echo e($msg); ?></div>
      <?php endif; ?>
      <form method="post">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Contact Person</label>
            <input class="form-control" name="name" required value="<?php echo e($name); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required value="<?php echo e($email); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input class="form-control" name="phone" required value="<?php echo e($phone); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">City</label>
            <input class="form-control" name="city" required value="<?php echo e($city); ?>">
          </div>
          <div class="col-12">
            <label class="form-label">Hospital Name</label>
            <input class="form-control" name="hospital_name" required value="<?php echo e($hname); ?>">
          </div>
          <div class="col-12">
            <label class="form-label">Address</label>
            <textarea class="form-control" name="address" rows="2" required><?php echo e($address); ?></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input class="form-control" type="password" name="password" required>
          </div>
        </div>
        <div class="mt-3 d-flex justify-content-between">
          <button class="btn btn-success">Register</button>
          <a class="btn btn-link" href="login.php">Back to Login</a>
        </div>
      </form>
    </div>
  </div>
</div>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
