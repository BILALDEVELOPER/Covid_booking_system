<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../includes/header.php';

$uid = current_user()['id'];
$res = $mysqli->query("
SELECT a.*, h.name AS hospital_name
FROM appointments a
JOIN hospitals h ON h.id=a.hospital_id
WHERE a.patient_id={$uid}
ORDER BY a.requested_at DESC
");
if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
}
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<div class="container my-4">
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <h1 class="h4 mb-3 text-primary">📅 My Appointments</h1>
      <?php if ($res->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>ID</th><th>Type</th><th>Hospital</th><th>Status</th>
              <th>Requested</th><th>Appointment Date</th>
              <th>Test Result</th><th>Vaccination</th>
            </tr>
          </thead>
          <tbody>
            <?php while($a=$res->fetch_assoc()): ?>
              <tr>
                <td><?php echo $a['id']; ?></td>
                <td><span class="badge bg-info"><?php echo e($a['type']); ?></span></td>
                <td><?php echo e($a['hospital_name']); ?></td>
                <td>
                  <span class="badge 
                    <?php echo $a['status']=='approved'?'bg-success':($a['status']=='pending'?'bg-warning text-dark':'bg-danger'); ?>">
                    <?php echo e($a['status']); ?>
                  </span>
                </td>
                <td><?php echo e($a['requested_at']); ?></td>
                <td><?php echo e($a['appointment_date']); ?></td>
                <td><?php echo e($a['test_result']); ?></td>
                <td><?php echo e($a['vaccination_status']); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <div class="alert alert-info">You have no appointments yet.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
