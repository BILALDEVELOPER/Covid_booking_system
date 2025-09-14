
<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_role('hospital');

$uid = current_user()['id'];
$hid = $mysqli->query("SELECT id FROM hospitals WHERE user_id={$uid}")->fetch_assoc()['id'];

// Update results/status
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id = (int)$_POST['id'];
    $test_result = $_POST['test_result'] ?? null;
    $vacc_status = $_POST['vaccination_status'] ?? null;

    $stmt = $mysqli->prepare("UPDATE appointments SET test_result=?, vaccination_status=?, status='completed' WHERE id=? AND hospital_id=?");
    $stmt->bind_param('ssii', $test_result, $vacc_status, $id, $hid);
    $stmt->execute();
    redirect('appointments.php');
}

$res = $mysqli->query("
SELECT a.*, u.name AS patient_name
FROM appointments a
JOIN users u ON u.id=a.patient_id
WHERE a.hospital_id={$hid}
ORDER BY a.requested_at DESC
");

require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">
<h1 class="h4 mb-3">Appointments</h1>
<table class="table table-sm align-middle">
  <thead><tr><th>ID</th><th>Type</th><th>Patient</th><th>Status</th><th>Appt Date</th><th>Test Result</th><th>Vaccination</th><th>Update</th></tr></thead>
  <tbody>
    <?php while($a=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $a['id']; ?></td>
        <td><?php echo e($a['type']); ?></td>
        <td><?php echo e($a['patient_name']); ?></td>
        <td><?php echo e($a['status']); ?></td>
        <td><?php echo e($a['appointment_date']); ?></td>
        <td><?php echo e($a['test_result']); ?></td>
        <td><?php echo e($a['vaccination_status']); ?></td>
        <td>
          <form class="d-flex gap-1" method="post">
            <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
            <select name="test_result" class="form-select form-select-sm">
              <option value="">-</option>
              <option value="positive">positive</option>
              <option value="negative">negative</option>
              <option value="inconclusive">inconclusive</option>
            </select>
            <select name="vaccination_status" class="form-select form-select-sm">
              <option value="">-</option>
              <option value="dose1">dose1</option>
              <option value="dose2">dose2</option>
              <option value="booster">booster</option>
              <option value="completed">completed</option>
            </select>
            <button class="btn btn-primary btn-sm">Save</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
