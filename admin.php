<?php
// admin.php — Single Page Admin Dashboard
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | BarangayConnect</title>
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
  <div class="profile">
    <img src="https://via.placeholder.com/150">
    <h6>Admin Name</h6>
    <small>Administrator</small>
  </div>

  <div class="nav-link active" onclick="showSection('dashboard')">
    <i class="bi bi-house"></i> Dashboard
  </div>
  <div class="nav-link" onclick="showSection('verification')">
    <i class="bi bi-person-check"></i> Account Verification
  </div>
  <div class="nav-link" onclick="showSection('requests')">
    <i class="bi bi-file-earmark-text"></i> Request Management
  </div>
  <div class="nav-link" onclick="showSection('incidents')">
    <i class="bi bi-exclamation-triangle"></i> Incident Reports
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
  <h4 class="mb-4">Dashboard Overview</h4>
  <div class="row">
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>New Requests</h6>
          <small>Pending approvals</small>
        </div>
        <i class="bi bi-file-earmark-text"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>Incident Reports</h6>
          <small>Under review</small>
        </div>
        <i class="bi bi-exclamation-triangle"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>Announcements</h6>
          <small>Active posts</small>
        </div>
        <i class="bi bi-megaphone"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box stat">
        <div>
          <h6>Notifications</h6>
          <small>Recent activity</small>
        </div>
        <i class="bi bi-bell"></i>
      </div>
    </div>
  </div>
</div>

<!-- ACCOUNT VERIFICATION -->
<div id="verification" class="section">
  <h4 class="mb-3">Account Verification</h4>
  <div class="card-box">
    <table class="table">
      <thead>
        <tr>
          <th>Name</th><th>Email</th><th>Submitted ID</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Juan Dela Cruz</td>
          <td>juan@example.com</td>
          <td>ID12345.png</td>
          <td>
            <button class="btn btn-success btn-sm">Approve</button>
            <button class="btn btn-danger btn-sm">Reject</button>
            <button class="btn btn-primary btn-sm">View Details</button>
          </td>
        </tr>
        <tr>
          <td>Maria Santos</td>
          <td>maria@example.com</td>
          <td>ID67890.png</td>
          <td>
            <button class="btn btn-success btn-sm">Approve</button>
            <button class="btn btn-danger btn-sm">Reject</button>
            <button class="btn btn-primary btn-sm">View Details</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- REQUEST MANAGEMENT -->
<div id="requests" class="section">
  <h4 class="mb-3">Request Management</h4>
  <div class="card-box">
    <ul class="nav nav-tabs mb-3">
      <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#pending">Pending</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#approved">Approved</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#rejected">Rejected</a></li>
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="pending">
        <table class="table">
          <thead><tr><th>Resident</th><th>Type</th><th>Date</th><th>Action</th></tr></thead>
          <tbody>
            <tr><td>Juan Dela Cruz</td><td>Residency</td><td>2025-01-10</td><td><button class="btn btn-success btn-sm">Approve</button></td></tr>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade" id="approved">
        <table class="table">
          <thead><tr><th>Resident</th><th>Type</th><th>Date</th></tr></thead>
          <tbody>
            <tr><td>Maria Santos</td><td>Indigency</td><td>2025-01-05</td></tr>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade" id="rejected">
        <table class="table">
          <thead><tr><th>Resident</th><th>Type</th><th>Date</th><th>Reason</th></tr></thead>
          <tbody>
            <tr><td>Pedro Reyes</td><td>Residency</td><td>2025-01-03</td><td>Incomplete form</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- INCIDENT REPORTS -->
<div id="incidents" class="section">
  <h4 class="mb-3">Incident Reports</h4>
  <div class="card-box">
    <table class="table">
      <thead><tr><th>Location</th><th>Description</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <tr><td>Main Street</td><td>Traffic violation</td><td>2025-01-12</td><td>Pending</td><td>
          <select class="form-select form-select-sm">
            <option>Pending</option>
            <option>Reviewed</option>
            <option>Resolved</option>
          </select>
        </td></tr>
      </tbody>
    </table>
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
    <hr>
    <p>Existing announcements can be edited or deleted here (placeholder).</p>
  </div>
</div>

<!-- NOTIFICATIONS -->
<div id="notifications" class="section">
  <h4 class="mb-3">Notifications</h4>
  <div class="card-box">
    <div class="notification-item">
      <i class="bi bi-bell"></i>
      <div class="notification-content">
        <p>New request submitted by <strong>Juan Dela Cruz</strong>.</p>
        <small>2 hours ago</small>
      </div>
    </div>
    <div class="notification-item">
      <i class="bi bi-bell"></i>
      <div class="notification-content">
        <p>New incident report under review.</p>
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

  document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
  event.currentTarget?.classList.add('active');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
