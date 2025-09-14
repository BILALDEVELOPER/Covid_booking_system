<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../includes/header.php';

$uid = current_user()['id'];
$user = current_user();
$cnt = $mysqli->query("SELECT COUNT(*) c FROM appointments WHERE patient_id={$uid}")->fetch_assoc()['c'];

$latest = $mysqli->query("
    SELECT a.*, h.name AS hospital_name 
    FROM appointments a
    JOIN hospitals h ON a.hospital_id = h.id
    WHERE a.patient_id = {$uid} 
    ORDER BY a.appointment_date DESC 
    LIMIT 3
");
?>
<style>
  /* 🎨 Color Palette */
:root {
  --primary: #003366;
  --secondary: #00b4d8;
  --accent: #90e0ef;
  --neutral: #f8f9fa;
  --text-dark: #011638;
}

/* Global */
body {
  background: var(--neutral);
  color: var(--text-dark);
}

/* Welcome */
.welcome-box {
  border-color: var(--primary) !important;
}

/* Stats Cards */
.stat-card {
  border: 1px solid var(--accent);
  transition: transform 0.3s, box-shadow 0.3s;
}
.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 15px rgba(0, 51, 102, 0.2);
}
.stat-card h3 {
  color: var(--primary);
}
.stat-card .upcoming { color: var(--secondary); }
.stat-card .active { color: var(--accent); }

/* Quick Actions Buttons */
.action-btn {
  border: none;
  transition: all 0.3s ease;
  font-weight: 500;
}
.action-btn.primary {
  background: var(--primary);
  color: #fff;
}
.action-btn.primary:hover {
  background: #002244;
}
.action-btn.secondary {
  background: var(--secondary);
  color: #fff;
}
.action-btn.secondary:hover {
  background: #0092b0;
}
.action-btn.accent {
  background: var(--accent);
  color: var(--text-dark);
}
.action-btn.accent:hover {
  background: #6fcde1;
  color: var(--text-dark);
}

/* Table */
.custom-table thead {
  background: var(--primary);
  color: #fff;
}
.custom-table th,
.custom-table td {
  border-color: var(--accent);
}

/* Status Badges */
.status {
  padding: 6px 12px;
  border-radius: 6px;
  color: #fff;
  font-weight: 500;
}
.status.confirmed { background: var(--secondary); }
.status.pending { background: var(--accent); color: var(--text-dark); }
.status.other { background: var(--primary); }

/* Tips Cards */
.tip-card {
  border: 1px solid var(--accent);
  transition: transform 0.3s, background 0.3s;
}
.tip-card:hover {
  transform: translateY(-5px);
  background: var(--neutral);
}

/* Notifications */
.custom-list .list-group-item {
  border-color: var(--accent);
  transition: background 0.3s;
}
.custom-list .list-group-item:hover {
  background: var(--accent);
  color: var(--text-dark);
}

/* Support Box */
.support-box a {
  font-weight: 500;
}

</style>
<link rel="stylesheet" href="/covid_booking_system/assets/css/dashboard.css">

<div class="container my-5 dashboard">
  <!-- Welcome Section -->
  <div class="welcome-box p-4 mb-4 rounded shadow-sm border-start border-4">
    <h2 class="h4 mb-1">Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h2>
    <p class="text-muted">Here is your patient dashboard overview.</p>
  </div>

  <!-- Stats Section -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card stat-card text-center p-3 h-100">
        <div class="mb-2 fs-2">📅</div>
        <h6 class="text-muted">Total Appointments</h6>
        <h3 class="fw-bold"><?php echo $cnt; ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card stat-card text-center p-3 h-100">
        <div class="mb-2 fs-2 upcoming">⏳</div>
        <h6 class="text-muted">Upcoming</h6>
        <h3 class="fw-bold">
          <?php
          $upcoming = $mysqli->query("SELECT COUNT(*) c FROM appointments WHERE patient_id={$uid} AND appointment_date >= CURDATE()")->fetch_assoc()['c'];
          echo $upcoming;
          ?>
        </h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card stat-card text-center p-3 h-100">
        <div class="mb-2 fs-2 active">✅</div>
        <h6 class="text-muted">Profile Status</h6>
        <h3 class="fw-bold">Active</h3>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="action-box p-4 mb-5 rounded shadow-sm">
    <h5 class="mb-3">Quick Actions</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <a class="btn action-btn primary w-100 py-3" href="search.php">🔍 Search Hospitals</a>
      </div>
      <div class="col-md-4">
        <a class="btn action-btn secondary w-100 py-3" href="appointments.php">📅 My Appointments</a>
      </div>
      <div class="col-md-4">
        <a class="btn action-btn accent w-100 py-3" href="profile.php">👤 My Profile</a>
      </div>
    </div>
  </div>

  <!-- Recent Appointments -->
  <div class="recent-box p-4 rounded shadow-sm mb-5">
    <h5 class="mb-3">Recent Appointments</h5>
    <?php if ($latest->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table align-middle text-center custom-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Hospital Name</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $latest->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['hospital_name']; ?></td>
                <td><?php echo date("d M Y", strtotime($row['appointment_date'])); ?></td>
                <td>
                  <?php if ($row['status'] == 'confirmed'): ?>
                    <span class="badge status confirmed">Confirmed</span>
                  <?php elseif ($row['status'] == 'pending'): ?>
                    <span class="badge status pending">Pending</span>
                  <?php else: ?>
                    <span class="badge status other">Other</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-muted">No recent appointments found.</p>
    <?php endif; ?>
  </div>

  <!-- Health Tips Section -->
  <div class="tips-box p-4 rounded shadow-sm mb-5">
    <h5 class="mb-3">Health Tips 🩺</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card tip-card p-3 h-100">
          <h6 class="fw-bold">💧 Stay Hydrated</h6>
          <p class="text-muted small">Drink at least 8 glasses of water daily to keep your body healthy.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card tip-card p-3 h-100">
          <h6 class="fw-bold">🏃‍♂️ Exercise</h6>
          <p class="text-muted small">Regular physical activity improves mental and physical well-being.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card tip-card p-3 h-100">
          <h6 class="fw-bold">🥗 Eat Healthy</h6>
          <p class="text-muted small">Maintain a balanced diet with fruits, vegetables, and proteins.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Notifications Section -->
  <div class="notify-box p-4 rounded shadow-sm mb-5">
    <h5 class="mb-3">Notifications 🔔</h5>
    <ul class="list-group custom-list">
      <li class="list-group-item">⚠️ Your next appointment is due in 2 days.</li>
      <li class="list-group-item">📢 New vaccination centers have been added in your city.</li>
      <li class="list-group-item">✅ Your last test result is now available.</li>
    </ul>
  </div>

  <!-- Support Section -->
  <div class="support-box p-4 rounded shadow-sm">
    <h5 class="mb-3">Need Help? 🤝</h5>
    <p class="text-muted">If you face any issue with booking or appointments, please contact our support team.</p>
    <a href="contact.php" class="btn action-btn primary">📞 Contact Support</a>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
