<?php
// bc.php — BarangayConnect Login & Sign Up (Single Page, New Design)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BarangayConnect</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --cream: #F8F3EA;
      --navy: #0B1957;
      --sky: #9ECCFA;
      --beige: #E6D8C7;
      --muted: #6B7280;
    }

    * {
      font-family: 'Inter', sans-serif;
    }

    body {
      background: linear-gradient(135deg, var(--cream), var(--beige));
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .auth-box {
      width: 100%;
      max-width: 460px;
      background: #fff;
      border-radius: 22px;
      padding: 42px 38px;
      box-shadow: 0 30px 70px rgba(11,25,87,0.15);
      position: relative;
    }

    /* LOGO */
    .logo {
      text-align: center;
      margin-bottom: 28px;
    }

    .logo svg {
      width: 52px;
      height: 52px;
      margin-bottom: 10px;
    }

    .logo h4 {
      margin: 0;
      font-weight: 700;
      color: var(--navy);
    }

    .logo span {
      color: var(--sky);
    }

    .tabs {
      display: flex;
      background: var(--cream);
      border-radius: 14px;
      overflow: hidden;
      margin-bottom: 28px;
    }

    .tab {
      flex: 1;
      text-align: center;
      padding: 10px;
      font-weight: 600;
      cursor: pointer;
      color: var(--muted);
    }

    .tab.active {
      background: var(--navy);
      color: #fff;
    }

    h5 {
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 6px;
    }

    .subtitle {
      font-size: 0.9rem;
      color: var(--muted);
      margin-bottom: 22px;
    }

    .form-control {
      border-radius: 12px;
      padding: 12px 14px;
      border: 1px solid var(--beige);
    }

    .form-control:focus {
      border-color: var(--navy);
      box-shadow: none;
    }

    .btn-main {
      background: var(--navy);
      color: #fff;
      border-radius: 14px;
      padding: 12px;
      font-weight: 600;
      border: none;
    }

    .btn-main:hover {
      background: #081244;
    }

    .role-box {
      display: flex;
      gap: 12px;
      margin-bottom: 18px;
    }

    .role-option {
      flex: 1;
      border: 2px solid var(--beige);
      border-radius: 14px;
      padding: 14px;
      text-align: center;
      cursor: pointer;
      transition: 0.2s;
    }

    .role-option input {
      display: none;
    }

    .role-option span {
      display: block;
      font-weight: 600;
      color: var(--navy);
    }

    .role-option small {
      color: var(--muted);
      font-size: 0.8rem;
    }

    .role-option.active {
      border-color: var(--navy);
      background: var(--cream);
    }

    .signup-form {
      display: none;
    }
  </style>
</head>
<body>

<div class="auth-box">

  <!-- LOGO -->
  <div class="logo">
    <svg viewBox="0 0 64 64">
      <path d="M12 10 Q32 2 52 10 V34 Q32 58 12 34 Z"
            fill="none" stroke="#0B1957" stroke-width="3"/>
      <path d="M20 30 L32 20 L44 30"
            stroke="#0B1957" stroke-width="3" fill="none"/>
      <rect x="24" y="30" width="16" height="12"
            rx="2" fill="#9ECCFA"/>
    </svg>
    <h4>Barangay<span>Connect</span></h4>
  </div>

  <!-- TABS -->
  <div class="tabs">
    <div class="tab active" onclick="showLogin()">Login</div>
    <div class="tab" onclick="showSignup()">Sign Up</div>
  </div>

  <!-- LOGIN -->
  <div class="login-form">
    <h5>Welcome Back</h5>
    <p class="subtitle">Login to your account</p>

    <form action="login.php" method="POST">
      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>

      <button class="btn btn-main w-100">Login</button>
    </form>
  </div>

  <!-- SIGN UP -->
  <div class="signup-form">
    <h5>Create Account</h5>
    <p class="subtitle">Choose your role and register</p>

    <!-- ROLE SELECTION -->
    <div class="role-box">
      <label class="role-option active" onclick="selectRole(this)">
        <input type="radio" name="role" value="resident" checked>
        <span>Resident</span>
        <small>Barangay citizen</small>
      </label>

      <label class="role-option" onclick="selectRole(this)">
        <input type="radio" name="role" value="official">
        <span>Official</span>
        <small>Barangay staff</small>
      </label>
    </div>

    <form action="signup.php" method="POST">
      <input type="hidden" name="role" id="roleInput" value="resident">

      <div class="mb-3">
        <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
      </div>

      <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>

      <button class="btn btn-main w-100">Create Account</button>
    </form>
  </div>

</div>

<script>
  function showSignup() {
    document.querySelector('.login-form').style.display = 'none';
    document.querySelector('.signup-form').style.display = 'block';
    document.querySelectorAll('.tab')[0].classList.remove('active');
    document.querySelectorAll('.tab')[1].classList.add('active');
  }

  function showLogin() {
    document.querySelector('.signup-form').style.display = 'none';
    document.querySelector('.login-form').style.display = 'block';
    document.querySelectorAll('.tab')[1].classList.remove('active');
    document.querySelectorAll('.tab')[0].classList.add('active');
  }

  function selectRole(el) {
    document.querySelectorAll('.role-option').forEach(r => r.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('roleInput').value = el.querySelector('input').value;
  }
</script>

</body>
</html>
