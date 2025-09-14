
<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_role('admin');

if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $mysqli->prepare("UPDATE hospitals SET status='approved' WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    redirect('hospitals.php');
}
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $mysqli->prepare("UPDATE hospitals SET status='rejected' WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    redirect('hospitals.php');
}

$res = $mysqli->query("SELECT h.*, u.name contact_name, u.email FROM hospitals h JOIN users u ON u.id=h.user_id ORDER BY h.created_at DESC");
require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h4 mb-3">Hospitals</h1>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<table class="table table-sm align-middle">
  <thead><tr><th>ID</th><th>Hospital</th><th>City</th><th>Status</th><th>Contact</th><th>Actions</th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td><?php echo e($r['name']); ?></td>
      <td><?php echo e($r['city']); ?></td>
      <td><span class="badge bg-<?php echo $r['status']==='approved'?'success':($r['status']==='rejected'?'danger':'warning'); ?>">
        <?php echo e($r['status']); ?>
      </span></td>
      <td><?php echo e($r['contact_name']); ?> (<?php echo e($r['email']); ?>)</td>
      <td class="d-flex gap-1">
        <a class="btn btn-success btn-sm" href="?approve=<?php echo $r['id']; ?>">Approve</a>
        <a class="btn btn-danger btn-sm" href="?reject=<?php echo $r['id']; ?>">Reject</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
