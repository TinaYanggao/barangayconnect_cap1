<?php
// official.php — Single Page Official Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Official Dashboard | BarangayConnect</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
  --cream:#F8F3EA;
  --navy:#0B1957;
  --sky:#9ECCFA;
  --beige:#E6D8C7;
}

* { font-family:'Inter',sans-serif; }

body { background:var(--cream); margin:0; }

.sidebar {
  width:260px;
  height:100vh;
  background:var(--navy);
  position:fixed;
  padding:26px;
  color:#fff;
}

.profile { text-align:center; margin-bottom:34px; }
.profile img {
  width:80px; height:80px;
  border-radius:50%;
  border:3px solid var(--sky);
}
.profile h6 { margin-top:12px; margin-bottom:2px; cursor:pointer; }
.profile small { color:#cbd5f5; }

.nav-link {
  color:#dbe3ff;
  padding:12px 14px;
  border-radius:12px;
  margin-bottom:6px;
  display:flex;
  align-items:center;
  gap:12px;
  cursor:pointer;
}
.nav-link:hover, .nav-link.active {
  background:var(--sky);
  color:var(--navy);
}

.main {
  margin-left:260px;
  padding:36px;
}

.section { display:none; }
.section.active { display:block; }

.card-box {
  background:#fff;
  border-radius:18px;
  padding:22px;
  box-shadow:0 20px 40px rgba(11,25,87,.08);
  margin-bottom:24px;
}

.btn-main {
  background:var(--navy);
  color:#fff;
  border-radius:12px;
  padding:10px 16px;
  border:none;
}

.btn-main:hover { background:#081244; }

.stat {
  display:flex;
  justify-content:space-between;
  align-items:center;
}
.stat i { font-size:28px; color:var(--sky); }

.notification-item {
  display:flex;
  align-items:flex-start;
  gap:12px;
  padding:12px 16px;
  margin-bottom:12px;
  border-radius:12px;
  background:#f5f5f5;
  box-shadow:0 4px 8px rgba(0,0,0,0.05);
  transition:background 0.3s;
}
.notification-item:hover {
  background:var(--sky);
  color:var(--navy);
}
.notification-item i {
  font-size:24px;
  color:var(--navy);
  flex-shrink:0;
}
.notification-content {
  flex:1;
}
.notification-content p {
  margin:0;
  font-size:14px;
}
.notification-content small {
  color:#6c757d;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="profile" onclick="showSection('profile')">
    <img src="https://via.placeholder.com/150">
    <h6>Official Name</h6>
    <small>Official</small>
  </div>

  <div class="nav-link active" onclick="showSection('dashboard')">
    <i class="bi bi-house"></i> Home Dashboard
  </div>
  <div class="nav-link" onclick="showSection('requestSubmission')">
    <i class="bi bi-file-earmark-text"></i> Request Submission
  </div>
  <div class="nav-link" onclick="showSection('requestHistory')">
    <i class="bi bi-clock-history"></i> Request History
  </div>
  <div class="nav-link" onclick="showSection('incidentFeedback')">
    <i class="bi bi-exclamation-triangle"></i> Incident & Feedback
  </div>
  <div class="nav-link" onclick="showSection('announcements')">
    <i class="bi bi-megaphone"></i> Announcements
  </div>
  <div class="nav-link" onclick="showSection('notifications')">
    <i class="bi bi-bell"></i> Notifications
  </div>

  <hr style="border-color:#3343a1">

  <a class="nav-link text-danger" href="logout.php">
    <i class="bi bi-box-arrow-right"></i> Logout
  </a>
</div>

<!-- MAIN -->
<div class="main">

<!-- DASHBOARD -->
<div id="dashboard" class="section active">
  <h4 class="mb-4">Home Dashboard</h4>
  <div class="row">
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>Requests</h6>
          <small>Submitted / Pending</small>
        </div>
        <i class="bi bi-file-earmark-text"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>Incidents</h6>
          <small>Review reports</small>
        </div>
        <i class="bi bi-exclamation-triangle"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>Announcements</h6>
          <small>Create / Edit</small>
        </div>
        <i class="bi bi-megaphone"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>Notifications</h6>
          <small>Recent alerts</small>
        </div>
        <i class="bi bi-bell"></i>
      </div>
    </div>
  </div>
</div>

<!-- PROFILE -->
<div id="profile" class="section">
  <h4 class="mb-3">Profile</h4>
  <div class="card-box">
    <form class="row g-3">
      <div class="col-12 text-center">
        <img id="profileImg" src="https://via.placeholder.com/150" style="width:100px;height:100px;border-radius:50%;border:3px solid var(--sky);cursor:pointer;">
        <input type="file" id="imgUpload" style="display:none;">
      </div>
      <div class="col-md-6"><input type="text" class="form-control" placeholder="Full Name"></div>
      <div class="col-md-6"><input type="email" class="form-control" placeholder="Email"></div>
      <div class="col-md-6"><input type="text" class="form-control" placeholder="Address"></div>
      <div class="col-md-6"><input type="number" class="form-control" placeholder="Age"></div>
      <div class="col-12"><button class="btn btn-main">Save</button></div>
    </form>
  </div>
</div>

<!-- REQUEST SUBMISSION -->
<div id="requestSubmission" class="section">
  <h4 class="mb-3">Request Submission</h4>
  <div class="card-box">
    <form class="row g-3">
      <div class="col-md-6"><input class="form-control" placeholder="Document / Credential Name"></div>
      <div class="col-md-6"><input class="form-control" placeholder="Purpose"></div>
      <div class="col-12"><input type="file" class="form-control"></div>
      <div class="col-12"><button class="btn btn-main">Submit Request</button></div>
    </form>
  </div>
</div>

<!-- REQUEST HISTORY -->
<div id="requestHistory" class="section">
  <h4 class="mb-3">Request History</h4>
  <div class="card-box">
    <table class="table">
      <thead><tr><th>Type</th><th>Date</th><th>Status</th></tr></thead>
      <tbody>
        <tr><td>Official ID Verification</td><td>2025-01-10</td><td><span class="badge bg-warning">Pending</span></td></tr>
        <tr><td>Document Submission</td><td>2025-01-05</td><td><span class="badge bg-success">Approved</span></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- INCIDENT & FEEDBACK -->
<div id="incidentFeedback" class="section">
  <h4 class="mb-3">Incident & Feedback Review</h4>
  <div class="card-box">
    <p>Placeholder for incident reports and resident feedback table/list.</p>
  </div>
</div>

<!-- ANNOUNCEMENTS -->
<div id="announcements" class="section">
  <h4 class="mb-3">Announcements</h4>
  <div class="card-box">
    <form class="row g-3">
      <div class="col-12"><input type="text" class="form-control" placeholder="Announcement Title"></div>
      <div class="col-12"><textarea class="form-control" rows="3" placeholder="Description"></textarea></div>
      <div class="col-12"><input type="file" class="form-control"></div>
      <div class="col-12"><button class="btn btn-main">Post Announcement</button></div>
    </form>
  </div>
</div>

<!-- NOTIFICATIONS -->
<div id="notifications" class="section">
  <h4 class="mb-3">Notifications</h4>
  <div class="card-box">
    <div class="notification-item">
      <i class="bi bi-bell"></i>
      <div class="notification-content">
        <p>New update on document verification.</p>
        <small>2 hours ago</small>
      </div>
    </div>
    <div class="notification-item">
      <i class="bi bi-bell"></i>
      <div class="notification-content">
        <p>Resident feedback submitted.</p>
        <small>5 hours ago</small>
      </div>
    </div>
  </div>
</div>

</div>

<script>
function showSection(id) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.getElementById(id).classList.add('active');

  document.querySelectorAll('.nav-link, .profile').forEach(n => n.classList.remove('active'));
  event.currentTarget?.classList.add('active');
}

// Profile image upload
document.getElementById('profileImg').addEventListener('click', function() {
  document.getElementById('imgUpload').click();
});
document.getElementById('imgUpload').addEventListener('change', function() {
  const reader = new FileReader();
  reader.onload = e => { document.getElementById('profileImg').src = e.target.result; };
  reader.readAsDataURL(this.files[0]);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
