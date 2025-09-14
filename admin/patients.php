<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../includes/header.php';

$res = $mysqli->query("SELECT id, name, email, phone, city, created_at FROM users WHERE role='patient' ORDER BY created_at DESC");
?>
<h1 class="h4 mb-3">All Patients</h1>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<table class="table table-striped table-sm">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Joined</th></tr></thead>
  <tbody>
    <?php while($p = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($p['id']); ?></td>
        <td><?php echo htmlspecialchars($p['name']); ?></td>
        <td><?php echo htmlspecialchars($p['email']); ?></td>
        <td><?php echo htmlspecialchars($p['phone']); ?></td>
        <td><?php echo htmlspecialchars($p['city']); ?></td>
        <td><?php echo htmlspecialchars($p['created_at']); ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
