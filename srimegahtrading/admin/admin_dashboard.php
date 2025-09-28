<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// DB connection
include "../config/config.php"; 

// Total Sales
$total_sales = 0;
$result = $conn->query("SELECT SUM(sale_price) AS total_sales FROM sale");
if ($row = $result->fetch_assoc()) {
    $total_sales = $row['total_sales'] ?? 0; // fixed: use total_sales alias
}

// Pending Sales
$pending_sales = 0;
$result2 = $conn->query("SELECT COUNT(*) AS total FROM sale WHERE sale_status='pending'");
if ($row2 = $result2->fetch_assoc()) {
    $pending_sales = $row2['total'] ?? 0; // fixed: use sale_status not status
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body {
      min-height: 100vh;
      display: flex;
    }
    .sidebar {
      width: 250px;
      background: #0d6efd;
      color: white;
      flex-shrink: 0;
    }
    .sidebar .nav-link {
      color: white;
    }
    .sidebar .nav-link.active {
      background: rgba(255,255,255,0.2);
      font-weight: bold;
    }
    .content {
      flex-grow: 1;
      padding: 20px;
      background: #f8f9fa;
    }
    .card-custom {
      border-radius: 15px;
      box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <?php include "../admin/nav/sidebar.php"; ?>

  <!-- Main Content -->
  <div class="content">
    <h2 class="mb-4">📊 Dashboard</h2>
    <div class="row">
      <!-- Total Sales -->
      <div class="col-md-6 mb-3">
        <div class="card card-custom text-white bg-success">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-cash-stack"></i> Total Sales</h5>
            <p class="card-text fs-3">RM <?= number_format($total_sales, 2); ?></p>
          </div>
        </div>
      </div>
      <!-- Pending Sales -->
      <div class="col-md-6 mb-3">
        <div class="card card-custom text-dark bg-warning">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-hourglass-split"></i> Pending Sales</h5>
            <p class="card-text fs-3"><?= $pending_sales; ?> Pending</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
