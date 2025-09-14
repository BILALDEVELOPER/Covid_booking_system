
<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_role('hospital');

$uid = current_user()['id'];
$hid = $mysqli->query("SELECT id FROM hospitals WHERE user_id={$uid}")->fetch_assoc()['id'];

// Approve/Reject
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $mysqli->prepare("UPDATE appointments SET status='approved' WHERE id=? AND hospital_id=?");
    $stmt->bind_param('ii', $id, $hid);
    $stmt->execute();
    redirect('requests.php');
}
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $mysqli->prepare("UPDATE appointments SET status='rejected' WHERE id=? AND hospital_id=?");
    $stmt->bind_param('ii', $id, $hid);
    $stmt->execute();
    redirect('requests.php');
}

$res = $mysqli->query("
SELECT a.*, u.name AS patient_name
FROM appointments a
JOIN users u ON u.id=a.patient_id
WHERE a.hospital_id={$hid} AND a.status='pending'
ORDER BY a.requested_at DESC
");

require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<h1 class="h4 mb-3">Incoming Requests</h1>
<table class="table table-sm">
  <thead><tr><th>ID</th><th>Type</th><th>Patient</th><th>Requested</th><th>Requested Date</th><th>Action</th></tr></thead>
  <tbody>
    <?php while($r=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $r['id']; ?></td>
        <td><?php echo e($r['type']); ?></td>
        <td><?php echo e($r['patient_name']); ?></td>
        <td><?php echo e($r['requested_at']); ?></td>
        <td><?php echo e($r['appointment_date']); ?></td>
        <td class="d-flex gap-1">
          <a class="btn btn-success btn-sm" href="?approve=<?php echo $r['id']; ?>">Approve</a>
          <a class="btn btn-danger btn-sm" href="?reject=<?php echo $r['id']; ?>">Reject</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
