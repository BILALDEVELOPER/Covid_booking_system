<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../includes/header.php';

// counts
$cntUsers = $mysqli->query("SELECT COUNT(*) c FROM users WHERE role='patient'")->fetch_assoc()['c'];
$cntHospPending = $mysqli->query("SELECT COUNT(*) c FROM hospitals WHERE status='pending'")->fetch_assoc()['c'];
$cntAppts = $mysqli->query("SELECT COUNT(*) c FROM appointments")->fetch_assoc()['c'];

// recent appointments
$recentAppts = $mysqli->query("
    SELECT a.id, u.name AS patient_name, h.name AS hospital_name, a.appointment_date
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    JOIN hospitals h ON a.hospital_id = h.id
    ORDER BY a.appointment_date DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

?>
<style>
/* Zalim Card */
.zalim-card {
  border-radius: 15px;
  transition: transform 0.3s, box-shadow 0.3s;
  background: linear-gradient(135deg, #003366, #00b4d8);
  color: #fff;
}

.zalim-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
}

.zalim-icon {
  font-size: 3rem;
  color: #90e0ef;
}

/* Zalim Buttons */
.zalim-btn {
  font-weight: 600;
  padding: 12px 25px;
  border-radius: 8px;
  background: #003366;
  color: #fff;
  transition: transform 0.2s, box-shadow 0.2s, background 0.3s;
}

.zalim-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
  background: #00b4d8;
}

/* Zalim Table */
.zalim-table {
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.zalim-table thead {
  background: linear-gradient(135deg, #003366, #00b4d8) !important;
  color: #fff;
  font-weight: 600;
}

.zalim-table th, .zalim-table td {
  vertical-align: middle;
  text-align: center;
}

.zalim-table tbody tr {
  background-color: #f8f9fa;
  transition: background-color 0.3s, transform 0.2s;
}

.zalim-table tbody tr:hover {
  background-color: #dceefc;
  transform: translateX(5px);
}

.zalim-table tbody td {
  font-weight: 500;
  color: #011638;
}

</style>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container my-5">
  <h2 class="mb-4 text-dark fw-bold">Admin Dashboard</h2>

  <!-- Quick Stats -->
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card zalim-card text-center shadow-lg">
        <div class="card-body">
          <i class="bi bi-people-fill zalim-icon mb-2"></i>
          <h5 class="card-title text-muted">Patients</h5>
          <h2 class="display-5 fw-bold"><?php echo $cntUsers; ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card zalim-card text-center shadow-lg">
        <div class="card-body">
          <i class="bi bi-hospital-fill zalim-icon mb-2"></i>
          <h5 class="card-title text-muted">Hospitals Pending</h5>
          <h2 class="display-5 fw-bold"><?php echo $cntHospPending; ?></h2>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card zalim-card text-center shadow-lg">
        <div class="card-body">
          <i class="bi bi-calendar-check-fill zalim-icon mb-2"></i>
          <h5 class="card-title text-muted">Appointments</h5>
          <h2 class="display-5 fw-bold"><?php echo $cntAppts; ?></h2>
        </div>
      </div>
    </div>
  </div>

  <!-- Action Buttons -->
  <div class="mt-4 d-flex flex-wrap gap-3">
    <a class="btn btn-primary zalim-btn" href="hospitals.php">Approve Hospitals</a>
    <a class="btn btn-success zalim-btn" href="appointments.php">View Appointments</a>
    <a class="btn btn-warning zalim-btn" href="vaccines.php">Manage Vaccines</a>
    <a class="btn btn-dark zalim-btn" href="patients.php">All Patients</a>
  </div>

  <!-- Recent Appointments Section -->
  <div class="mt-5">
    <h4 class="mb-3 text-dark fw-bold">Recent Appointments</h4>
    <div class="table-responsive">
      <table class="table table-striped zalim-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Date & Time</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentAppts as $idx => $appt): ?>
            <tr>
              <td><?php echo $idx + 1; ?></td>
              <td><?php echo htmlspecialchars($appt['patient_name']); ?></td>
              <td><?php echo htmlspecialchars($appt['hospital_name']); ?></td>
              <td><?php echo date("d M Y, h:i A", strtotime($appt['appointment_date'])); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>