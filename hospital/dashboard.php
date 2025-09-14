<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('hospital');
require_once __DIR__ . '/../includes/header.php';

$uid = current_user()['id'];
$hid = $mysqli->query("SELECT id FROM hospitals WHERE user_id={$uid}")->fetch_assoc()['id'];

// Stats
$cntPending = $mysqli->query("SELECT COUNT(*) c FROM appointments WHERE hospital_id={$hid} AND status='pending'")->fetch_assoc()['c'];
$cntToday   = $mysqli->query("SELECT COUNT(*) c FROM appointments WHERE hospital_id={$hid} AND DATE(appointment_date)=CURDATE()")->fetch_assoc()['c'];
$cntConfirm = $mysqli->query("SELECT COUNT(*) c FROM appointments WHERE hospital_id={$hid} AND status='confirmed'")->fetch_assoc()['c'];
$cntTotal   = $mysqli->query("SELECT COUNT(*) c FROM appointments WHERE hospital_id={$hid}")->fetch_assoc()['c'];

// ✅ Recent 5 appointments query (ye missing thi)
$recentAppointments = $mysqli->query("
    SELECT u.name AS patient, a.appointment_date, a.status 
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    WHERE a.hospital_id={$hid} AND u.role='patient'
    ORDER BY a.appointment_date DESC 
    LIMIT 5
");

// Dummy notifications
$notifications = [
  ["New request received today", "2025-09-10"],
  ["Reminder: Update hospital profile", "2025-09-09"],
  ["5 patients booked for tomorrow", "2025-09-09"]
];

// Dummy feedback
$feedback = [
  ["Ali Khan", "Great service, very professional."],
  ["Sara Ahmed", "Booking was smooth and easy."],
  ["Hamza Iqbal", "Doctors were very cooperative."]
];
?>
<link rel="stylesheet" href="/covid_booking_system/assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
  body {
    background-color: #f8f9fa;
    font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #011638;
    transition: all 0.3s;
  }
  body.dark-mode { background-color: #1e1e1e; color: #f1f1f1; }

  .dashboard-header {
    background: linear-gradient(135deg, #003366, #00b4d8);
    color: #fff; padding: 30px; border-radius: 15px;
    margin-bottom: 30px; text-align: center;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  }
  .dashboard-header h2 { margin: 0; font-weight: bold; }

  .stat-card {
    background: #fff; border-radius: 15px; padding: 25px;
    text-align: center; border: 1px solid #90e0ef;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .stat-card:hover { transform: translateY(-6px); box-shadow: 0 8px 20px rgba(0,51,102,0.25); }
  body.dark-mode .stat-card { background: #2a2a2a; border-color: #555; }

  .stat-icon {
    width: 60px; height: 60px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 15px; font-size: 28px; color: #fff;
  }
  .stat-title { font-weight: 600; color: #003366; }
  body.dark-mode .stat-title { color: #90e0ef; }
  .stat-number { font-size: 2rem; font-weight: bold; color: #00b4d8; }

  .info-card {
    background: #fff; border-radius: 15px; padding: 20px;
    border: 1px solid #90e0ef; box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
  }
  .info-card:hover { transform: translateY(-4px); }
  body.dark-mode .info-card { background: #2a2a2a; border-color: #555; }
  .info-card h4 { color: #003366; font-weight: 600; margin-bottom: 15px; }
  body.dark-mode .info-card h4 { color: #90e0ef; }

  .table-custom th { background: #003366; color: #fff; text-align: center; }
  .table-custom td { text-align: center; vertical-align: middle; }
  body.dark-mode .table-custom th { background: #222; }

  .feedback {
    background: #f9fafc; border-left: 4px solid #00b4d8;
    padding: 10px 15px; margin-bottom: 10px; border-radius: 6px;
  }
  body.dark-mode .feedback { background: #333; color: #fff; }

  .toggle-btn {
    position: absolute; top: 20px; right: 20px;
    background: #fff; border: none; border-radius: 50px;
    padding: 6px 12px; cursor: pointer;
    font-size: 14px; font-weight: bold;
  }
</style>

<div class="container py-4">

  <!-- Header -->
  <div class="dashboard-header position-relative">
    <h2>🏥 Hospital Dashboard</h2>
    <p>Manage your appointments, requests & reports efficiently</p>
    <button class="toggle-btn" onclick="toggleDarkMode()">🌙</button>
  </div>

  <!-- Stats -->
  <div class="row g-4 mb-4">
    <div class="col-md-3 col-6"><div class="stat-card">
      <div class="stat-icon" style="background:#f6ab13;">⏳</div>
      <div class="stat-title">Pending</div>
      <div class="stat-number"><?= $cntPending; ?></div>
    </div></div>
    <div class="col-md-3 col-6"><div class="stat-card">
      <div class="stat-icon" style="background:#f05d23;">📅</div>
      <div class="stat-title">Today</div>
      <div class="stat-number"><?= $cntToday; ?></div>
    </div></div>
    <div class="col-md-3 col-6"><div class="stat-card">
      <div class="stat-icon" style="background:#00b4d8;">✅</div>
      <div class="stat-title">Confirmed</div>
      <div class="stat-number"><?= $cntConfirm; ?></div>
    </div></div>
    <div class="col-md-3 col-6"><div class="stat-card">
      <div class="stat-icon" style="background:#003366;">📊</div>
      <div class="stat-title">Total</div>
      <div class="stat-number"><?= $cntTotal; ?></div>
    </div></div>
  </div>

    
<div class="mt-4 d-flex gap-2 mb-4">
  <a class="btn btn-primary" href="requests.php">Manage Requests</a>
  <a class="btn btn-secondary" href="appointments.php">All Appointments</a>
</div>


  <!-- Recent Appointments + Notifications + Feedback -->
  <div class="row g-4">
    <div class="col-lg-6 col-12"><div class="info-card h-100">
      <h4>🗂️ Recent Appointments</h4>
      <table class="table table-bordered table-custom">
        <thead><tr><th>Patient</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <?php while($row = $recentAppointments->fetch_assoc()): ?>
          <tr>
            <td><?= $row['patient']; ?></td>
            <td><?= date("d M Y", strtotime($row['appointment_date'])); ?></td>
            <td><span class="badge bg-<?= $row['status']=='pending'?'warning':($row['status']=='confirmed'?'success':'secondary'); ?>">
              <?= ucfirst($row['status']); ?></span>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div></div>

    <div class="col-lg-3 col-12"><div class="info-card h-100">
      <h4>🔔 Notifications</h4>
      <ul class="list-unstyled">
        <?php foreach($notifications as $n): ?>
        <li>⚡ <?= $n[0]; ?> <br><small class="text-muted"><?= $n[1]; ?></small></li>
        <?php endforeach; ?>
      </ul>
    </div></div>

    <div class="col-lg-3 col-12"><div class="info-card h-100">
      <h4>💬 Patient Feedback</h4>
      <?php foreach($feedback as $f): ?>
        <div class="feedback"><strong><?= $f[0]; ?></strong><br><?= $f[1]; ?></div>
      <?php endforeach; ?>
    </div></div>
  </div>

  <!-- Charts -->
  <div class="row g-4 mb-4 mt-3">
    <div class="col-lg-6 col-12"><div class="info-card h-100">
      <h4>📈 Appointment Overview</h4>
      <canvas id="appointmentChart" height="200"></canvas>
    </div></div>
    <div class="col-lg-6 col-12"><div class="info-card h-100">
      <h4>📊 Monthly Trend</h4>
      <canvas id="monthlyChart" height="200"></canvas>
    </div></div>
  </div>
</div>

<script>
function toggleDarkMode(){ document.body.classList.toggle("dark-mode"); }
new Chart(document.getElementById('appointmentChart').getContext('2d'), {
  type:'doughnut',
  data:{labels:['Pending','Today','Confirmed'],datasets:[{
    data:[<?= $cntPending; ?>,<?= $cntToday; ?>,<?= $cntConfirm; ?>],
    backgroundColor:['#f6ab13','#f05d23','#00b4d8']
  }]},
  options:{responsive:true,plugins:{legend:{position:'bottom'}}}
});
new Chart(document.getElementById('monthlyChart').getContext('2d'), {
  type:'bar',
  data:{labels:['Jan','Feb','Mar','Apr','May','Jun'],datasets:[{
    label:'Appointments',data:[5,9,7,11,6,10],backgroundColor:'#00b4d8'
  }]},
  options:{responsive:true,plugins:{legend:{display:false}}}
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
