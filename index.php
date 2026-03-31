<!DOCTYPE html>
<html>
<head>
<title>SCMS</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background: #f4f6f9;
  font-family: 'Segoe UI', sans-serif;
}

.main-box {
  margin-top: 120px;  /* updated */
}

.card {
  border-radius: 12px;
}

.btn {
  border-radius: 8px;
}

.btn:hover {
  transform: scale(1.03);
  transition: 0.2s;
}
</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">SCMS</span>
  </div>
</nav>

<!-- Main Content -->
<div class="container main-box text-center" style="max-width: 600px;">

  <div class="card shadow-lg p-5">

    <h1 class="mb-3">Smart Complaint Management System</h1>

    <p class="text-muted mb-4">Welcome to SCMS Project</p>

    <div class="d-grid gap-3 col-6 mx-auto">

  <a href="register.php" class="btn btn-primary">User Registration</a>

  <a href="login.php" class="btn btn-success">User Login</a>

  <a href="admin.php" class="btn btn-dark">Admin Panel</a>

</div>

  </div>

</div>

</body>
</html>