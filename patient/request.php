<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_role('patient');

$hid = (int)($_GET['hid'] ?? 0);
$hospital = $mysqli->query("SELECT * FROM hospitals WHERE id={$hid} AND status='approved'")->fetch_assoc();
if (!$hospital) {
    http_response_code(404);
    echo "Hospital not found or not approved.";
    exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $type = $_POST['type'] ?? 'test';
    $date = $_POST['appointment_date'] ?? null;
    $uid = current_user()['id'];

    $stmt = $mysqli->prepare("INSERT INTO appointments (patient_id, hospital_id, type, status, requested_at, appointment_date) VALUES (?,?,?,?,NOW(),?)");
    $status = 'pending';
    $stmt->bind_param('iisss', $uid, $hid, $type, $status, $date);
    $stmt->execute();
    redirect('appointments.php');
}

require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<div class="container my-4">
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <h1 class="h4 mb-3 text-primary">📝 Request Appointment</h1>
      <h5 class="card-title mb-3"><?php echo e($hospital['name']); ?> <span class="text-muted">(<?php echo e($hospital['city']); ?>)</span></h5>
      <form method="post">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Type</label>
            <select class="form-select" name="type">
              <option value="test">COVID Test</option>
              <option value="vaccination">Vaccination</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Preferred Date</label>
            <input class="form-control" type="date" name="appointment_date" required>
          </div>
        </div>
        <div class="mt-4">
          <button class="btn btn-success">✅ Submit Request</button>
          <a class="btn btn-outline-secondary" href="search.php">⬅ Back</a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
