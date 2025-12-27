<?php
// resident.php — Single Page Resident Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Resident Dashboard | BarangayConnect</title>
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

.profile { text-align:center; margin-bottom:34px; cursor:pointer; }
.profile img {
  width:80px; height:80px;
  border-radius:50%;
  border:3px solid var(--sky);
}
.profile h6 { margin-top:12px; margin-bottom:2px; }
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

.stars i { color:#facc15; font-size:22px; }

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

/* Profile section */
.profile-box img {
  width:100px;
  height:100px;
  border-radius:50%;
  border:3px solid var(--sky);
  margin-bottom:12px;
}
.profile-box input {
  margin-bottom:12px;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="profile" onclick="showSection('profile')">
    <img src="https://via.placeholder.com/150">
    <h6>Juan Dela Cruz</h6>
    <small>Resident</small>
  </div>

  <div class="nav-link active" onclick="showSection('home')">
    <i class="bi bi-house"></i> Home Dashboard
  </div>
  <div class="nav-link" onclick="showSection('request')">
    <i class="bi bi-file-earmark-text"></i> Request Forms
  </div>
  <div class="nav-link" onclick="showSection('history')">
    <i class="bi bi-clock-history"></i> Request History
  </div>
  <div class="nav-link" onclick="showSection('incident')">
    <i class="bi bi-exclamation-triangle"></i> Incident Reports
  </div>
  <div class="nav-link" onclick="showSection('feedback')">
    <i class="bi bi-star"></i> Feedback & Reviews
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

<!-- HOME -->
<div id="home" class="section active">
  <h4 class="mb-4">Home Dashboard</h4>
  <div class="row">
    <div class="col-md-4">
      <div class="card-box stat">
        <div>
          <h6>Document Requests</h6>
          <small>Residency / Indigency</small>
        </div>
        <i class="bi bi-file-earmark"></i>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-box stat">
        <div>
          <h6>Incident Reports</h6>
          <small>Submit complaints</small>
        </div>
        <i class="bi bi-exclamation-circle"></i>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card-box stat">
        <div>
          <h6>Announcements</h6>
          <small>Community updates</small>
        </div>
        <i class="bi bi-megaphone"></i>
      </div>
    </div>
  </div>
</div>

<!-- PROFILE -->
<div id="profile" class="section">
  <h4 class="mb-3">My Profile</h4>
  <div class="card-box profile-box">
    <form class="row g-3" method="post" enctype="multipart/form-data">
      <div class="col-12 text-center">
        <img src="https://via.placeholder.com/150" id="profilePreview">
        <input type="file" class="form-control" id="profilePhoto" onchange="previewPhoto(event)">
      </div>
      <div class="col-md-6">
        <input type="text" class="form-control" name="fullname" placeholder="Full Name" value="Juan Dela Cruz">
      </div>
      <div class="col-md-6">
        <input type="email" class="form-control" name="email" placeholder="Email" value="juan@example.com">
      </div>
      <div class="col-md-6">
        <input type="text" class="form-control" name="address" placeholder="Address" value="123 Barangay St.">
      </div>
      <div class="col-md-6">
        <input type="number" class="form-control" name="age" placeholder="Age" value="30">
      </div>
      <div class="col-12">
        <button class="btn btn-main" type="submit" name="saveProfile">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- REQUEST -->
<div id="request" class="section">
  <h4 class="mb-3">Request Certificate</h4>
  <div class="card-box">
    <form class="row g-3">
      <div class="col-md-6"><input class="form-control" placeholder="Full Name"></div>
      <div class="col-md-6"><input class="form-control" placeholder="Address"></div>
      <div class="col-md-4"><input class="form-control" placeholder="Age"></div>
      <div class="col-md-4">
        <select class="form-control">
          <option>Marital Status</option>
          <option>Single</option>
          <option>Married</option>
        </select>
      </div>
      <div class="col-md-4">
        <select class="form-control">
          <option>Certificate Type</option>
          <option>Residency</option>
          <option>Indigency</option>
        </select>
      </div>
      <div class="col-12"><input class="form-control" placeholder="Purpose"></div>
      <div class="col-12"><button class="btn btn-main">Submit</button></div>
    </form>
  </div>
</div>

<!-- HISTORY -->
<div id="history" class="section">
  <h4 class="mb-3">Request History</h4>
  <div class="card-box">
    <table class="table">
      <thead>
        <tr><th>Type</th><th>Date</th><th>Status</th></tr>
      </thead>
      <tbody>
        <tr><td>Residency</td><td>2025-01-10</td><td><span class="badge bg-warning">Pending</span></td></tr>
        <tr><td>Indigency</td><td>2025-01-05</td><td><span class="badge bg-success">Approved</span></td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- INCIDENT -->
<div id="incident" class="section">
  <h4 class="mb-3">Incident Reporting</h4>
  <div class="card-box">
    <form class="row g-3">
      <div class="col-md-6"><input class="form-control" placeholder="Location"></div>
      <div class="col-12"><textarea class="form-control" rows="3" placeholder="Description"></textarea></div>
      <div class="col-12"><input type="file" class="form-control"></div>
      <div class="col-12"><button class="btn btn-main">Submit Report</button></div>
    </form>
  </div>
</div>

<!-- FEEDBACK -->
<div id="feedback" class="section">
  <h4 class="mb-3">Feedback & Reviews</h4>
  <div class="card-box">
    <div class="stars mb-2">
      <i class="bi bi-star-fill"></i>
      <i class="bi bi-star-fill"></i>
      <i class="bi bi-star-fill"></i>
      <i class="bi bi-star"></i>
      <i class="bi bi-star"></i>
    </div>
    <textarea class="form-control mb-3" placeholder="Write feedback..."></textarea>
    <button class="btn btn-main">Submit</button>
  </div>
</div>

<!-- NOTIFICATIONS -->
<div id="notifications" class="section">
  <h4 class="mb-3">Notifications</h4>
  <div class="card-box">
    <div class="notification-item">
      <i class="bi bi-check-circle"></i>
      <div class="notification-content">
        <p>Your request for <strong>Residency Certificate</strong> was approved.</p>
        <small>2 hours ago</small>
      </div>
    </div>
    <div class="notification-item">
      <i class="bi bi-megaphone"></i>
      <div class="notification-content">
        <p>New community announcement posted: <strong>Barangay Clean-Up Drive</strong>.</p>
        <small>5 hours ago</small>
      </div>
    </div>
    <div class="notification-item">
      <i class="bi bi-exclamation-triangle"></i>
      <div class="notification-content">
        <p>Incident report submitted on <strong>Main Street</strong> is under review.</p>
        <small>1 day ago</small>
      </div>
    </div>
  </div>
</div>

</div>

<script>
function showSection(id) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.getElementById(id).classList.add('active');

  document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
  event.currentTarget?.classList.add('active');
}

// Preview selected profile photo
function previewPhoto(event) {
  const reader = new FileReader();
  reader.onload = function(){
    const output = document.getElementById('profilePreview');
    output.src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}
</script>

</body>
</html>
