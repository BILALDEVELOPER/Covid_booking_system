<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_role('patient');

$u = current_user();
$id = $u['id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';

    $stmt = $mysqli->prepare("UPDATE users SET name=?, phone=?, address=?, city=? WHERE id=? AND role='patient'");
    $stmt->bind_param('ssssi', $name, $phone, $address, $city, $id);
    $stmt->execute();
    $msg = '✅ Profile updated successfully.';
}

$me = $mysqli->query("SELECT * FROM users WHERE id={$id}")->fetch_assoc();
require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<div class="container my-4">
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <h1 class="h4 mb-3 text-primary">👤 My Profile</h1>
      <?php if($msg): ?><div class="alert alert-success"><?php echo e($msg); ?></div><?php endif; ?>
      <form method="post" class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input class="form-control" name="name" value="<?php echo e($me['name']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input class="form-control" name="phone" value="<?php echo e($me['phone']); ?>">
        </div>
        <div class="col-12">
          <label class="form-label">Address</label>
          <input class="form-control" name="address" value="<?php echo e($me['address']); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">City</label>
          <input class="form-control" name="city" value="<?php echo e($me['city']); ?>">
        </div>
        <div class="col-12">
          <button class="btn btn-primary">💾 Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
