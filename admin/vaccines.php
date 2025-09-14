
<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_role('admin');

// Add vaccine
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = $_POST['name'] ?? '';
    $count = (int)($_POST['available_count'] ?? 0);
    $status = $count > 0 ? 'available' : 'unavailable';
    $stmt = $mysqli->prepare("INSERT INTO vaccines (name, available_count, status) VALUES (?,?,?)");
    $stmt->bind_param('sis', $name, $count, $status);
    $stmt->execute();
    redirect('vaccines.php');
}

// Toggle status quick
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $v = $mysqli->query("SELECT * FROM vaccines WHERE id={$id}")->fetch_assoc();
    if ($v) {
        $new = $v['status']==='available'?'unavailable':'available';
        $stmt = $mysqli->prepare("UPDATE vaccines SET status=? WHERE id=?");
        $stmt->bind_param('si', $new, $id);
        $stmt->execute();
    }
    redirect('vaccines.php');
}

$res = $mysqli->query("SELECT * FROM vaccines ORDER BY name");
require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="h4 mb-3">Vaccines</h1>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<form class="row g-2 mb-3" method="post">
  <div class="col-md-5"><input class="form-control" name="name" placeholder="Vaccine name" required></div>
  <div class="col-md-3"><input class="form-control" name="available_count" type="number" placeholder="Available count" value="0" min="0"></div>
  <div class="col-md-2"><button class="btn btn-primary w-100">Add</button></div>
</form>

<table class="table table-sm align-middle">
  <thead><tr><th>ID</th><th>Name</th><th>Available</th><th>Status</th><th>Action</th></tr></thead>
  <tbody>
    <?php while($v=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $v['id']; ?></td>
        <td><?php echo e($v['name']); ?></td>
        <td><?php echo e($v['available_count']); ?></td>
        <td><span class="badge bg-<?php echo $v['status']==='available'?'success':'secondary'; ?>"><?php echo e($v['status']); ?></span></td>
        <td><a class="btn btn-outline-secondary btn-sm" href="?toggle=<?php echo $v['id']; ?>">Toggle</a></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
