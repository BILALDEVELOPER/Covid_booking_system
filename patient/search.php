<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../includes/header.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$rows = false;

if (!empty($q)) {
    $like = "%" . strtolower($q) . "%";
    $stmt = $mysqli->prepare("
        SELECT h.*, u.name AS contact_name, u.phone 
        FROM hospitals h 
        JOIN users u ON u.id = h.user_id 
        WHERE h.status='approved' 
        AND (LOWER(h.name) LIKE ? OR LOWER(h.city) LIKE ?)
    ");
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $rows = $stmt->get_result();
} else {
    $rows = $mysqli->query("
        SELECT h.*, u.name AS contact_name, u.phone 
        FROM hospitals h 
        JOIN users u ON u.id = h.user_id 
        WHERE h.status='approved' 
        ORDER BY h.name
    ");
}
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<div class="container my-4">
  <h1 class="h4 mb-3 text-primary">🏥 Search Hospitals</h1>

  <form class="row g-2 mb-4" method="get">
    <div class="col-md-8">
      <input class="form-control" name="q" placeholder="Hospital name or city" value="<?php echo htmlspecialchars($q); ?>">
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100" type="submit">🔍 Search</button>
    </div>
  </form>

  <?php if ($rows && $rows->num_rows > 0): ?>
    <div class="alert alert-info">Hospitals found: <?php echo $rows->num_rows; ?></div>
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle">
        <thead  >
          <tr>
            <th>Hospital</th>
            <th>City</th>
            <th>Contact</th>
            <th>Vaccines Available</th>
            <th>Request</th>
          </tr>
        </thead>
        <tbody>
        <?php while($h = $rows->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($h['name']); ?></td>
            <td><?php echo htmlspecialchars($h['city']); ?></td>
            <td><?php echo htmlspecialchars($h['contact_name']); ?> (<?php echo htmlspecialchars($h['phone']); ?>)</td>
            <td><?php echo htmlspecialchars($h['available_vaccines']); ?></td>
            <td>
              <a class="btn btn-sm btn-success" href="request.php?hid=<?php echo $h['id']; ?>">Request</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-warning">⚠ No hospitals found.</div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
