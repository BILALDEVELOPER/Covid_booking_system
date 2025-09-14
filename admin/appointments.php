
<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
require_role('admin');

$period = $_GET['period'] ?? 'day';
$date = $_GET['date'] ?? date('Y-m-d');
list($start, $end) = period_date_range($period, $date);

// Fetch appointments in the range
$stmt = $mysqli->prepare("
SELECT a.*, p.name AS patient_name, h.name AS hospital_name
FROM appointments a
JOIN users u ON u.id=a.patient_id
JOIN users p ON p.id=a.patient_id
JOIN hospitals ho ON ho.id=a.hospital_id
JOIN users hu ON hu.id=ho.user_id
JOIN hospitals h2 ON h2.id=a.hospital_id
JOIN hospitals h3 ON h3.id=a.hospital_id
JOIN hospitals h ON h.id=a.hospital_id
WHERE DATE(a.requested_at) BETWEEN ? AND ?
ORDER BY a.requested_at DESC
");
$stmt->bind_param('ss', $start, $end);
$stmt->execute();
$res = $stmt->get_result();

// Export CSV
if (isset($_GET['export']) && $_GET['export'] === '1') {
    $rows = [];
    $headers = ['ID','Type','Patient','Hospital','Status','Requested At','Appointment Date','Test Result','Vaccination Status'];
    $res->data_seek(0);
    while($r = $res->fetch_assoc()) {
        $rows[] = [
            $r['id'], $r['type'], $r['patient_name'], $r['hospital_name'], $r['status'],
            $r['requested_at'], $r['appointment_date'], $r['test_result'], $r['vaccination_status']
        ];
    }
    $file = export_csv("appointments_{$period}_{$start}_to_{$end}.csv", $headers, $rows);
    $url = (require __DIR__ . '/../config/config.php')['app_url'] . '/exports/' . basename($file);
    header("Location: " . $url);
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">

<h1 class="h4 mb-3">Appointments Report</h1>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-3">
    <select class="form-select" name="period">
      <option value="day"   <?php echo $period==='day'?'selected':''; ?>>Day</option>
      <option value="week"  <?php echo $period==='week'?'selected':''; ?>>Week</option>
      <option value="month" <?php echo $period==='month'?'selected':''; ?>>Month</option>
    </select>
  </div>
  <div class="col-md-3">
    <input class="form-control" type="date" name="date" value="<?php echo e($date); ?>">
  </div>
  <div class="col-md-3">
    <button class="btn btn-primary w-100">Filter</button>
  </div>
  <div class="col-md-3">
    <a class="btn btn-outline-success w-100" href="?period=<?php echo e($period); ?>&date=<?php echo e($date); ?>&export=1">Export CSV</a>
  </div>
</form>

<table class="table table-striped table-sm">
  <thead><tr><th>ID</th><th>Type</th><th>Patient</th><th>Hospital</th><th>Status</th><th>Requested</th><th>Appt Date</th><th>Test</th><th>Vaccination</th></tr></thead>
  <tbody>
    <?php while($a=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $a['id']; ?></td>
        <td><?php echo e($a['type']); ?></td>
        <td><?php echo e($a['patient_name']); ?></td>
        <td><?php echo e($a['hospital_name']); ?></td>
        <td><?php echo e($a['status']); ?></td>
        <td><?php echo e($a['requested_at']); ?></td>
        <td><?php echo e($a['appointment_date']); ?></td>
        <td><?php echo e($a['test_result']); ?></td>
        <td><?php echo e($a['vaccination_status']); ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
