<?php
session_start();

if(!isset($_SESSION['name']))
{
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(to right, #e3f2fd, #f4f6f9);
  font-family: 'Segoe UI', sans-serif;
}

.box {
  margin-top: 80px;
}

.card {
  border-radius: 12px;
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}
</style>

</head>

<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">

    <span class="navbar-brand fw-bold">
      Welcome, <?php echo $_SESSION['name']; ?>
    </span>

    <div>
      <a href="my_complaints.php" class="btn btn-light btn-sm me-2">
        My Complaints
      </a>

      <a href="logout.php" class="btn btn-danger btn-sm">
        Logout
      </a>
    </div>

  </div>
</nav>

<div class="container box text-center">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-lg p-4">

        <h3 class="mb-3">User Dashboard</h3>

        <p class="text-muted">Manage your complaints easily</p>

        <a href="complaint.php" class="btn btn-primary w-100 mb-3">
          Submit Complaint
        </a>

        <a href="my_complaints.php" class="btn btn-secondary w-100 mb-3">
          My Complaints
        </a>

      </div>

    </div>
  </div>
</div>

</body>
</html>